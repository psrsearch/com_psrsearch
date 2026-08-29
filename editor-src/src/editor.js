// Component-local CKEditor 5 build for the psrsearch certification page editor.
// Exposes window.PsrsearchEditor.create(el, opts) — a ClassicEditor with image
// upload + media embed, wired to the psrsearch upload endpoints.

import {
	ClassicEditor,
	Essentials, Paragraph, Heading,
	Bold, Italic, Strikethrough, Code,
	Link, LinkImage,
	List, BlockQuote, HorizontalLine,
	Image, ImageToolbar, ImageCaption, ImageStyle, ImageResize, ImageInsert, ImageUpload,
	MediaEmbed,
	SourceEditing,
	GeneralHtmlSupport
} from 'ckeditor5';

// A custom upload adapter that POSTs the file (plus the CSRF token, as a form
// field — HubZero's checkToken reads it from the POST body) to a psrsearch
// endpoint and resolves with the stored URL.
class PsrsearchUploadAdapter {
	constructor(loader, url, tokenField) {
		this.loader = loader;
		this.url = url;
		this.tokenField = tokenField;
	}

	upload() {
		return this.loader.file.then(file => new Promise((resolve, reject) => {
			const data = new FormData();
			data.append('upload', file);
			if (this.tokenField) {
				data.append(this.tokenField, '1');
			}
			fetch(this.url, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(r => r.json())
				.then(j => {
					if (j && j.url) {
						resolve({ default: j.url });
					} else {
						reject((j && j.error && j.error.message) || 'Upload failed.');
					}
				})
				.catch(() => reject('Upload failed.'));
		}));
	}

	abort() {}
}

function makeUploadPlugin(url, tokenField) {
	return function (editor) {
		editor.plugins.get('FileRepository').createUploadAdapter =
			loader => new PsrsearchUploadAdapter(loader, url, tokenField);
	};
}

window.PsrsearchEditor = {
	create(el, opts) {
		opts = opts || {};
		return ClassicEditor.create(el, {
			licenseKey: 'GPL',
			plugins: [
				Essentials, Paragraph, Heading,
				Bold, Italic, Strikethrough, Code,
				Link, LinkImage,
				List, BlockQuote, HorizontalLine,
				Image, ImageToolbar, ImageCaption, ImageStyle, ImageResize, ImageInsert, ImageUpload,
				MediaEmbed, SourceEditing, GeneralHtmlSupport
			],
			extraPlugins: [ makeUploadPlugin(opts.imageUploadUrl, opts.tokenField) ],
			toolbar: [
				'heading', '|',
				'bold', 'italic', 'strikethrough', 'code', 'link', '|',
				'bulletedList', 'numberedList', 'blockQuote', 'horizontalLine', '|',
				'insertImage', 'mediaEmbed', '|',
				'sourceEditing', '|',
				'undo', 'redo'
			],
			image: {
				toolbar: [
					'imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|',
					'toggleImageCaption', 'imageTextAlternative', '|', 'resizeImage'
				]
			},
			mediaEmbed: { previewsInData: true },
			// keep <video>/<iframe> etc. that we may paste or that come from embeds
			htmlSupport: {
				allow: [
					{ name: 'video', attributes: true, classes: true, styles: true },
					{ name: 'source', attributes: true },
					{ name: 'iframe', attributes: true, classes: true, styles: true }
				]
			}
		});
	}
};
