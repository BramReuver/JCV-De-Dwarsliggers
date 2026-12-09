/* Beheer: foto's kiezen voor albums en bestanden voor magazines. */
jQuery(function ($) {
	$(document).on('click', '.dw-gallery-knop', function (e) {
		e.preventDefault();
		var veld = $(this).closest('.dw-veld');
		var input = veld.find('.dw-gallery-input');
		var ids = input.val() ? input.val().split(',') : [];
		var frame = wp.media({ title: "Foto's voor dit album", button: { text: "Deze foto's gebruiken" }, library: { type: 'image' }, multiple: 'add' });
		frame.on('open', function () {
			var sel = frame.state().get('selection');
			ids.forEach(function (id) { var a = wp.media.attachment(id); a.fetch(); sel.add(a); });
		});
		frame.on('select', function () {
			var sel = frame.state().get('selection').toJSON();
			var nieuw = sel.map(function (a) { return a.id; });
			input.val(nieuw.join(','));
			var prev = veld.find('.dw-gallery-preview').empty();
			sel.forEach(function (a) {
				var src = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
				prev.append($('<img>').attr({ src: src, alt: '' }));
			});
			veld.find('.dw-gallery-aantal').text(nieuw.length + " foto's");
		});
		frame.open();
	});
	$(document).on('click', '.dw-gallery-leeg', function (e) {
		e.preventDefault();
		if (!window.confirm("Alle foto's uit dit album halen? (De bestanden blijven in de mediabibliotheek.)")) { return; }
		var veld = $(this).closest('.dw-veld');
		veld.find('.dw-gallery-input').val('');
		veld.find('.dw-gallery-preview').empty();
		veld.find('.dw-gallery-aantal').text("0 foto's");
	});
	$(document).on('click', '.dw-file-knop', function (e) {
		e.preventDefault();
		var veld = $(this).closest('.dw-veld');
		var frame = wp.media({ title: 'Kies het PDF-bestand', button: { text: 'Gebruiken' }, library: { type: 'application/pdf' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			veld.find('.dw-file-input').val(a.id);
			veld.find('.dw-file-naam').text(a.filename);
		});
		frame.open();
	});
	/* Webversies vooraf aanmaken (Gereedschap > Dwarsliggers-overname). */
	$('#dw-webversies').on('click', function () {
		var knop = $(this).prop('disabled', true);
		var status = $('#dw-webversies-status');
		var fouten = 0;
		var stap = function (offset) {
			$.post(ajaxurl, { action: 'dw_webversies', _ajax_nonce: knop.data('nonce'), offset: offset }).done(function (r) {
				if (!r.success) { status.text('Er ging iets mis. Probeer het opnieuw.'); knop.prop('disabled', false); return; }
				fouten += r.data.fout;
				status.text(r.data.klaar + ' van ' + r.data.totaal + " foto's verwerkt" + (fouten ? ' (' + fouten + ' niet gelukt)' : ''));
				if (r.data.klaar < r.data.totaal) { stap(r.data.klaar); } else { status.append(' – klaar!'); knop.prop('disabled', false); }
			}).fail(function () { status.text('Verbinding verbroken bij ' + offset + '. Klik nogmaals op Start om verder te gaan.'); knop.prop('disabled', false); });
		};
		stap(0);
	});
});
