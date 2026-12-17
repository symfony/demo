<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 *
 * @return array<string, array{    // Import name as key, description of the imported file as value
 *     path: string,               // Logical, relative or absolute path to the file
 *     type?: 'js'|'css'|'json',   // Type of the file, defaults to 'js'
 *     entrypoint?: bool,          // Whether the file is an entrypoint, for 'js' only
 * }|array{
 *     version: string,            // Version of the remote package
 *     package_specifier?: string, // Remote "package-name/path" specifier, defaults to the import name
 *     type?: 'js'|'css'|'json',
 *     entrypoint?: bool,
 *     esm?: bool,                 // Whether jsDelivr's ESM build is used, defaults to true
 * }>
 */
return [
    '@hotwired/stimulus' => ['version' => '3.2.2'],
    '@popperjs/core' => ['version' => '2.11.8'],
    '@symfony/stimulus-bundle' => ['path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js'],
    '@symfony/ux-live-component' => ['path' => './vendor/symfony/ux-live-component/assets/dist/live_controller.js'],
    'admin' => ['path' => './assets/admin.js', 'entrypoint' => true],
    'app' => ['path' => './assets/app.js', 'entrypoint' => true],
    'bloodhound-js' => ['version' => '1.2.3'],
    'bootstrap' => ['version' => '5.3.9'],
    'bootstrap-tagsinput' => ['version' => '0.7.1'],
    'component-emitter' => ['version' => '1.3.1'],
    'es6-promise' => ['version' => '3.3.1'],
    'flatpickr' => ['version' => '4.6.13'],
    'flatpickr/dist/flatpickr.min.css' => ['version' => '4.6.13', 'type' => 'css'],
    'flatpickr/dist/l10n' => ['version' => '4.6.13'],
    'highlight.js/lib/core' => ['version' => '11.12.0'],
    'highlight.js/lib/languages/php' => ['version' => '11.12.0'],
    'highlight.js/lib/languages/twig' => ['version' => '11.12.0'],
    'highlight.js/styles/github-dark-dimmed.css' => ['version' => '11.12.0', 'type' => 'css'],
    'jquery' => ['version' => '3.8.0'],
    'lato-font/css/lato-font.css' => ['version' => '3.0.0', 'type' => 'css'],
    'object-assign' => ['version' => '4.1.1'],
    'storage2' => ['version' => '0.1.2'],
    'superagent' => ['version' => '3.8.3'],
    'typeahead.js' => ['version' => '0.11.1'],
];
