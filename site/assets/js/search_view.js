jQuery(document).ready( function () {
	var table1, table2;
	var member_id, survey_ids, searchfields;
	var columns;

	jQuery('#startDate').datepicker({ dateFormat: 'yy-mm-dd'});
	jQuery('#endDate').datepicker({ dateFormat: 'yy-mm-dd'});

	member_id = getDataFromElementById('member_id', extract = true, json = false);
    survey_ids = getDataFromElementById('survey_ids', extract = true, json = false);
    searchfields = getDataFromElementById('searchfields', extract = true, json = false);

	columns = [
		{ 
			data: 'plot_id',
			name: 'id',
			title: 'ID',
			render: 
				function(data, type, row) {
					if (type === 'display') {
						return "<a href='/psrsearch/plots/view/" + row.plot_id + "?return=" + btoa('/psrsearch/search') + "'>" + row.plot_id + "</a>";
					}
					return data;
				}
		},
		{ 
			data: 'survey_alias',
			name: 'survey',
			title: 'Survey'
		},
		{ 
			data: 'member_name',
			name: 'member',
			title: 'Member',
		  	render: 
				function(data, type, row) {
					return row.firstname + " " + row.lastname;
				},
			visible: false
		},
		{ 
			data: 'team_name',
			name: 'team',
			title: 'Team',
			visible: false
		},
		{ 
			data: "ra",
			name: 'ra',
			title: "RA",
			render: 
				function(data, type, row) {
					return 	parseFloat(row.RA_hr).toFixed(0).padStart(2, '0') + ":" + 
							parseFloat(row.RA_min).toFixed(0).padStart(2, '0') + ":" + 
							parseFloat(row.RA_sec).toFixed(0).toString().padStart(2, '0');
				}
		},
		{ 
			data: "dec",
			name: 'dec',
			title: 'DEC',
			render: 
				function(data, type, row) {
					return 	((row.Dec_deg > 0) ? '+' : '-') +
							Math.abs(parseFloat(row.Dec_deg).toFixed(0)).toString().padStart(2, '0') + ":" +
							parseFloat(row.Dec_min).toFixed(0).toString().padStart(2, '0') + ":" +
							parseFloat(row.Dec_sec).toFixed(0).toString().padStart(2, '0');
				}
		},
		{ 
			data: "mjd",
			name: 'mjd',
			title: "MJD",
			render: 
				function(data, type, row) {
					return parseFloat(row.mjd).toFixed(0);
				}
		},
		{ 
			data: "period",
			name: 'period',
			title: "Period",
			render: 
				function(data, type, row) {
					return parseFloat(row.period).toFixed(5);
				} 
		},
		{ 
			data: "DM",
			name: 'dm',
			title: "DM"
		},
		{ 
			data: "chi2",
			name: 'chi2',
			title: "X2"
		},
		{ 
			data: "profile",
			name: 'profile',
			title: "Profile"
		},
		{ 
			data: "subints",
			name: 'subints',
			title: "Subints"
		},
		{ 
			data: "subbands",
			name: 'subbands',
			title: "Subbands"
		},
		{ 
			data: "dmcurve",
			name: 'dmcurve',
			title: "DMcurve"
		},
		{ 
			data: "profile",
			name: 'snrhisto',
			title: "SNRhisto",
			visible: false
		},
		{ 
			data: "subints",
			name: 'dmhisto',
			title: "DMhisto",
			visible: false
		},
		{ 
			data: "subbands",
			name: 'sigmadm',
			title: "SigmaDM",
			visible: false
		},
		{ 
			data: "dmcurve",
			name: 'dmtime',
			title: "DMtime",
			visible: false
		},
		{ 
			data: "score",
			name: 'score',
			title: "Score"
		},
		{ 
			data: "noise",
			name: 'noise',
			title: "Noise",
			visible: false
		},
		{ 
			data: "rfi",
			name: 'rfi',
			title: "RFI",
			visible: false
		},
		{ 
			data: "maybe",
			name: 'maybe',
			title: "Maybe",
			visible: false
		},
		{ 
			data: "known",
			name: 'known',
			title: "Known",
			visible: false
		},
		{ 
			data: "new_pulsar",
			name: 'new',
			title: "New",
			visible: false
		},
		{
			data: null,
			name: "Grade",
			title: "Grade",
			render:
				function(data, type, row) {
					if (row.rfi == '1') {
					    return "RFI";
					}
					if (row.maybe == '1') {
					    return "Maybe";
					}
					if (row.new_pulsar == '1') {
					    return "New";
					}
					if (row.known != "0" && row.known != null) {
						if (row.known == "1") {
					    	return "Known";
						} else {
							return "Known<br>(" + row.known + ")"; 
						}
					}
					if (row.noise == '1') {
					    return "Noise";
					}
					return "No Grade";
				}
		},
		{ 
			data: "grades",
			name: 'grades',
			title: "Grades",
			render: 
				function(data, type, row) {
					if (type == "display") {
						return row.count + "/" + row.wcount;
					}
					return row.count;
				},
			visible: false 
		},
		{ 
			data: "data_type",
			name: 'state',
			title: "State",
			visible: false 
		},
		{ 
			data: "count",
			name: 'count',
			title: "Count",
			visible: false 
		}
	];

	
	if (!searchfields.exclude_prepfold && !searchfields.exclude_singlepulse)
	{
    	table2 = $('#table2').DataTable( {
			columns: columns,
			bInfo: false,
			lengthChange: false,
			searching: false,
			dom: '<"top"i>rt<"bottom"fl><"clear">',
    	});

		table2.column('profile:name').visible(false);
		table2.column('subints:name').visible(false);
		table2.column('subbands:name').visible(false);
		table2.column('dmcurve:name').visible(false);
		table2.column('chi2:name').visible(false);
		table2.column('dm:name').visible(false);
		table2.column('period:name').visible(false);
		table2.column('snrhisto:name').visible(true);
		table2.column('dmhisto:name').visible(true);
		table2.column('sigmadm:name').visible(true);
		table2.column('dmtime:name').visible(true);

		$('#table2 caption').html('<b>Singlepulse Plots</b>')
	}
	else
	{
		$('#section2').hide();
	}

	if (!searchfields.exclude_prepfold || !searchfields.exclude_singlepulse)
	{
		table1 = $('#table1').DataTable( {
			processing: true,
			language: {
				'loadingRecords': '&nbsp;',
				'processing': '<div class="spinner">Searching...</div>'
			},
			order: [],
			columns: columns,
			paging: true,
			pagingType: 'numbers',
			pageLength: 50,
			searching: false,
			serverSide: true,
			ajax: { 
				url: '/api/psrsearch/datatable/search',
				type: "GET",
				data: function ( d ) {
					d.member_id = member_id
					d.survey_ids = survey_ids
					for (let k in searchfields) {
						d[k] = searchfields[k]
					}
				},
				"dataSrc": function ( json ) {

					if (typeof table2 !== 'undefined' && typeof table2.clear !== 'undefined') {
						pp = json.data.filter( function(d) { return d.plot_type == "1"} );
						spp = json.data.filter( function(d) { return d.plot_type == "2"} );
    					table2.clear().rows.add(spp).draw();
						return pp;
					}

					return json.data.filter( function(d) { return true; });
					
				}
			},
		});

		if (searchfields.exclude_prepfold)
		{
			table1.column('profile:name').visible(false);
			table1.column('subints:name').visible(false);
			table1.column('subbands:name').visible(false);
			table1.column('dmcurve:name').visible(false);
			table1.column('chi2:name').visible(false);
			table1.column('dm:name').visible(false);
			table1.column('period:name').visible(false);
			table1.column('snrhisto:name').visible(true);
			table1.column('dmhisto:name').visible(true);
			table1.column('sigmadm:name').visible(true);
			table1.column('dmtime:name').visible(true);
	
			$('#table1 caption').html('<b>Singlepulse Plots</b>')
		}
		else
		{
			$('#table1 caption').html('<b>Periodicity/Prepfold Plots</b>')
		}
	}
	else
	{
		$('#section1').hide();
	}

	if (typeof table1.clear !== 'undefined') {
		if (searchfields.search_individual_scores)
		{
			table1.column('member:name').visible(true);
			table1.column('team:name').visible(true);
			table2.column('member:name').visible(true);
			table2.column('team:name').visible(true);
	
		}
		else if (searchfields.search_no_scores)
		{
			table1.column('member:name').visible(false);
			table1.column('team:name').visible(false);
			table1.column('profile:name').visible(false);
			table1.column('subints:name').visible(false);
			table1.column('subbands:name').visible(false);
			table1.column('dmcurve:name').visible(false);
			table2.column('snrhisto:name').visible(false);
			table2.column('dmhisto:name').visible(false);
			table2.column('sigmadm:name').visible(false);
			table2.column('dmtime:name').visible(false);
		}
	}

	function getDataFromElementById(id, extract = false, json = false) {
		var element = document.getElementById(id);
		if (element == null) return null;
		var string = element.textContent || element.innerText; // fallback for IE ≤ 8
		if (string == "") return "";
		data = JSON.parse(string);
		if (extract) { element.innerHTML = ''; }
		if (json) { data = JSON.parse(data); }
		return(data)
	}

} );
