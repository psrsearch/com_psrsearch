$(document).ready( function () {

    view = getDataFromElementById('view', extract = true, json = false);
    survey_id = getDataFromElementById('survey_id', extract = true, json = false);
    
    $('#plot_list').DataTable( {
		order: [],
		columns: [
		    { "data": 'plot_id',
                "render": function(data, type, row) {
                    if (type === 'display') {
                        return "<a href='/psrsearch/plots/view/" + row.plot_id + "'>" + row.plot_id + "</a>";
                    }
                    return data;
                }
            },
    		{ "data": "ra",
                "render": function(data, type, row) {
                    if (type === 'display') {
                        ra_hr = padLeadingZeros(row.ra_hr,2);
                        ra_min = padLeadingZeros(row.ra_min,2);
                        ra_sec = padLeadingZeros( parseFloat(row.ra_sec).toFixed(0),2);
                        return ra_hr + ":" + ra_min + ":" + ra_sec;
                    }
                    return data;
                }
            },
    		{ "data": "dec",
                "render": function(data, type, row) {
                    if (type === 'display') {
                        if (row.dec > 0) 
			{
				dir = '+';
			}
			else
			{
				dir = '';
			}
			
                        dec_hr = padLeadingZeros(row.dec_deg,2);
                        dec_min = padLeadingZeros(row.dec_min,2);
                        dec_sec = padLeadingZeros( parseFloat(row.dec_sec).toFixed(0),2);
                        return dir + dec_hr + ":" + dec_min + ":" + dec_sec;
                    }
                    return data;
                }
            },
    		{ "data": "mjd",
                "render": function(data, type, row) {
                     if (type === 'display') {
                        return parseFloat(row.mjd).toFixed(0);
                    }
                    return data;
                }
            },
    		{ "data": "period",
                "render": function(data, type, row) {
                     if (type === 'display') { 
                        return parseFloat(row.period*1000.0).toFixed(3);
                    }
                    return data;
                } },
    		{ "data": "DM" },
    		{ "data": "chi2" },
    		{ "data": "profileavg" },
    		{ "data": "subintsavg" },
    		{ "data": "subbandsavg" },
    		{ "data": "DMcurveavg" },
    		{ "data": "rfiavg" },
    		{ "data": "knownavg" },
  		],
		paging: true,
        pagingType: 'numbers',
        pageLength: 50,
		searching: false,
        serverSide: true,
		ajax: { url: '/api/psrsearch/datatable/plots?finished_plots=1' + '&survey_id=' + survey_id + '&view=' + view},
    });
    
    


} );

function padLeadingZeros(num, size) {
    var s = num+"";
    while (s.length < size) s = "0" + s;
    return s;
}

function getDataFromElementById(id, extract = false, json = false) {
    console.log("id="+id);
    var element = document.getElementById(id);
    console.log(element);
    if (element == null) return null;
    var string = element.textContent || element.innerText; // fallback for IE ≤ 8
    console.log("string=" +string);
    if (string == "") return "";
    data = JSON.parse(string);
    console.log("data="+data);
    if (extract) { element.innerHTML = ''; }
    console.log('cp1');
    if (json) { data = JSON.parse(data); }
    console.log('cp2');
    return(data)
}

