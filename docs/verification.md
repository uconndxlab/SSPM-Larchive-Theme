SSPM database integration is contained entirely in `public/themes/SSPM-Larchive-Theme`.

The homepage Blade view loads theme helpers from `src/bootstrap.php` and queries existing published, visible items through Laravel's existing Eloquent models. Cards use real item metadata, collection names, assigned terms, and media. The item Blade view prepares its own presentation data from the item supplied by the existing controller. No controller, route, application service, application parser, Composer configuration, database schema, or existing test changes are required.

Theme helpers normalize media paths, select primary recordings and resources, apply visibility when rendering attachments, and adapt existing SRT/OHMS parsers for transcript segments. Audio/video playback uses the existing `media.stream` route. Images and downloads use the configured public disk URLs; download links specify original filenames through the HTML `download` attribute. Media delivery authorization and byte-range behavior remain the responsibility of the existing Laravel application; this theme does not add endpoint-level authorization or new download routes.

Verification on September 16, 2026:

- 16 tests passed, 149 assertions: 10 theme integration tests plus the existing four theme-resolution and two media upload security tests. Integration tests use SQLite in memory and isolated storage.
- Headless Chrome against an isolated fixture database: search; combined category/language/duration filters; unknown durations; clear controls; refresh; empty results; grid/list switching; WAV playback with generic MIME metadata; seeking; recording selection; missing and failed playback; rejected play requests; overview/transcript/resource tabs; real WebM video playback and transcript segment seeking. No JavaScript runtime exceptions were observed.
- All 49 existing items rendered successfully with an unsaved administrator used solely for read-only template verification.
- JavaScript syntax checks and `git diff --check` passed. `git diff --exit-code -- app routes tests` confirmed no application, route, or existing test changes.

Run the theme integration and relevant existing regression tests from the Laravel root:

```sh
vendor/bin/phpunit -c phpunit.xml public/themes/SSPM-Larchive-Theme/tests tests/Feature/ThemeTest.php tests/Feature/MediaChunkUploadSecurityTest.php
```

Current data: two collections and all 49 items are drafts. There are no published homepage records or qualifying featured exhibitions. All 115 originals, including 40 WAV attachments, remain absent from the configured public disk. [missing-media.json](missing-media.json) lists their media IDs, item IDs, stored paths, and normalized paths. Database records and originals were not altered.

The existing Laravel `.gitignore` excludes `public/themes/*`, so these theme changes remain on disk and do not appear in ordinary Git status/diff output. Standalone `front-ends` prototypes and decorative assets were left unchanged. The pre-existing untracked `package-lock.json` was preserved. Nothing was staged, committed, pushed, or changed in Git configuration.

## Chapter navigation and full transcripts

This integration requires Larchive core revision `2ab2287` or later with the chapter and extracted-metadata migrations already applied. SSPM consumes `App\Support\OralHistory::forItem()` on audio and video item pages. Its authorized recording entries supply playback URLs and chapter cues. The Overview uses those cues when they are available and retains SSPM’s existing OHMS and other timestamp navigation when no chapter index is visible. The Transcript tab uses core’s full text and keeps the existing timed entries. A signed-in visitor with access can download the original transcript through the existing protected route. Protected recording and supplemental-resource links use the core stream route.

### Staging checks

- Use a staging copy of Kevin Brooks, item 17. In the core item editor, attach the supplied `.vtt.txt` as a chapter index for the original WAV. Confirm that Overview shows ten chapters, from **Childhood faith and coming to Islam** at 00:00:01 through **Closing thoughts: religion and caring for the community** at 00:34:29.
- Confirm the player stays paused on load. Use Tab and Enter to select a chapter, then seek with the existing controls. Check the active chapter at transitions and in gaps. Switch tabs during playback and confirm that the recording keeps playing at the same position.
- Confirm Transcript shows the complete Word-derived text with speaker labels and paragraph breaks. Compare the Resources transcript download to the original document and check that existing resources still appear for authorized visitors. Only existing chapter keywords appear on the story page.
- Repeat with two recordings, including a recording linked to a chapter index that is different from the starting recording. Check a restricted recording, index, or transcript as both a signed-out and an authorized visitor. Also check legacy OHMS, VTT and SRT items, an item with no transcript, and an image or document item.

Run the checked-in regression tests from the Laravel root, using the supplied file only as a local fixture:

```sh
SSPM_CHAPTER_VTT=/path/to/Brooks-item17-draft.vtt.txt vendor/bin/phpunit -c phpunit.xml \
  public/themes/SSPM-Larchive-Theme/tests tests/Feature/ChapterIndexTest.php \
  tests/Feature/ThemeTest.php tests/Feature/MediaChunkUploadSecurityTest.php
node --test public/themes/SSPM-Larchive-Theme/tests/story.test.cjs
```

The Brooks fixture test is skipped if the file is unavailable. A separate check with a read-only snapshot of the local archive verified all ten chapters, the complete extracted text from the original Word file, a byte-range response from the original recording, and a matching checksum for the Word download. The snapshot alone received the test upload and cached text.

### Theme deployment

Verify the required core revision and migrations on staging first. Release the updated theme package to `public/themes/SSPM-Larchive-Theme` and keep the active theme key `sspm`. Use the normal server procedure to refresh compiled Blade views and purge cached copies of `js/story.js` and `css/styles.css`. Run the staging checks before release. To roll back the theme, restore its previous package and refresh the same caches. The core stores indexes independently of the theme.

For Word originals, full text depends on core’s extracted-text cache. With no cached text, the authorized original download remains available. The theme performs no extraction or content backfill. Direct URLs that already exist on a web server’s public storage remain subject to that server’s access configuration.
