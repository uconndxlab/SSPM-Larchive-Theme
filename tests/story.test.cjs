const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');
const test = require('node:test');
const { runInNewContext } = require('node:vm');

function element(dataset = {}) {
  const node = new EventTarget();
  const attributes = new Map();
  return Object.assign(node, {
    dataset,
    classList: { toggle() {} },
    click: () => node.dispatchEvent(new Event('click')),
    setAttribute: (key, value) => attributes.set(key, value),
    getAttribute: key => attributes.get(key),
    removeAttribute: key => attributes.delete(key),
  });
}

test('chapter clicks seek and switch recordings while playback and manual seeking update the highlight', () => {
  const player = Object.assign(element({ mediaId: '1', available: '1' }), {
    tagName: 'VIDEO',
    hidden: true,
    duration: 20,
    currentTime: 0,
    paused: true,
    play() {
      this.paused = false;
      this.dispatchEvent(new Event('play'));
      return Promise.resolve();
    },
    pause() {
      this.paused = true;
      this.dispatchEvent(new Event('pause'));
    },
    load() {
      this.duration = NaN;
      this.currentTime = 0;
      this.dispatchEvent(new Event('emptied'));
    },
  });
  const chapter = (recording, start, end) => element({ chapterRecording: recording, start, end });
  const beginning = chapter('1', '0', '3');
  const later = chapter('1', '4.25', '7');
  const video = chapter('2', '7.25', '10');
  const legacy = element({ start: '2' });
  const chapters = [beginning, later, video];
  const tabs = [element(), element(), element()];
  const panels = [element(), element(), element()];
  const status = element();
  const recordingSelect = Object.assign(element(), {
    options: [{ value: '/audio', dataset: { mediaId: '1', kind: 'audio', available: '1' } },
      { value: '/video', dataset: { mediaId: '2', kind: 'video', available: '1' } }],
  });
  const document = Object.assign(new EventTarget(), {
    getElementById: id => ({ 'story-player': player, 'playback-status': status, 'recording-select': recordingSelect })[id],
    querySelector: () => null,
    querySelectorAll: selector => ({
      '[data-chapter-recording]': chapters,
      '[data-start]:not([data-chapter-recording])': [legacy],
      '.selections [role="tab"]': tabs,
      '.story-content [role="tabpanel"]': panels,
    })[selector],
  });

  runInNewContext(readFileSync(join(__dirname, '../js/story.js'), 'utf8'), { document, window: new EventTarget() });
  document.dispatchEvent(new Event('DOMContentLoaded'));
  assert.equal(player.currentTime, 0);
  assert.equal(player.paused, true);
  const current = () => chapters.filter(button => button.getAttribute('aria-current') === 'true');
  assert.deepEqual(current(), []);

  player.play();
  assert.deepEqual(current(), [beginning]);
  player.currentTime = 4.5;
  player.dispatchEvent(new Event('timeupdate'));
  assert.deepEqual(current(), [later]);

  later.click();
  assert.equal(player.currentTime, 4.25);
  tabs[1].click();
  assert.equal(panels[1].hidden, false);
  assert.equal(player.paused, false);
  assert.equal(player.currentTime, 4.25);

  legacy.click();
  assert.equal(player.currentTime, 2);
  player.dispatchEvent(new Event('seeked'));
  assert.deepEqual(current(), [beginning]);
  player.currentTime = 3;
  player.dispatchEvent(new Event('seeking'));
  assert.deepEqual(current(), []);

  video.click();
  assert.equal(recordingSelect.value, '/video');
  assert.equal(player.src, '/video');
  assert.equal(player.hidden, false);
  assert.equal(player.controls, true);
  assert.equal(player.paused, false);
  assert.equal(player.currentTime, 7.25);
  assert.deepEqual(current(), [video]);

  player.duration = 20;
  player.dispatchEvent(new Event('loadedmetadata'));
  assert.equal(player.currentTime, 7.25);
  player.currentTime = 10;
  player.dispatchEvent(new Event('seeked'));
  assert.deepEqual(current(), []);
});
