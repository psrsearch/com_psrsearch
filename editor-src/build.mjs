import * as esbuild from 'esbuild';
import { copyFile, mkdir } from 'fs/promises';

await mkdir('../site/assets/js', { recursive: true });
await mkdir('../site/assets/css', { recursive: true });

await esbuild.build({
	entryPoints: ['src/editor.js'],
	bundle: true,
	format: 'iife',
	minify: true,
	legalComments: 'none',
	target: ['es2020'],
	outfile: '../site/assets/js/psrsearch-editor.js',
});

// CKEditor 5 ships its editor + content styles as one stylesheet in the new
// (v42+) architecture; ship it as a component asset.
await copyFile('node_modules/ckeditor5/dist/ckeditor5.css', '../site/assets/css/psrsearch-editor.css');

console.log('built psrsearch-editor.js + .css');
