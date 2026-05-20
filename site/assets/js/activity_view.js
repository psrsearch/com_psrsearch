$(document).ready( function () {

    member_id = getDataFromElementById('member_id', extract = true, json = false);
    view = getDataFromElementById('view', extract = true, json = false);
    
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
    		{ "data": 'created' },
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
                        if (row.dec_hr > 0) 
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
                        if (row.period == null)
                        {
                            return ""
                        }

                        return parseFloat(row.period).toFixed(5);
                    }
                    return data;
                } },
    		{ "data": "DM" },
    		{ "data": "chi2" },
            { "data": "score",
                render:
                    function(data, type, row) {
                        if (type === 'display') {
                            if (row.score > 0)
                            {
                                return row.score + " (" + row.profile + "+" + row.subbands + "+" + row.subints + "+" + row.DMcurve + ")"
                            }
                        }
                        return data;
    
                    } 
            },
            { "data": null,
                name: "Grade",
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
            { "data": "comment" }
        ],
		paging: true,
        pagingType: 'numbers',
        pageLength: 50,
		searching: false,
        serverSide: true,
		ajax: { url: '/api/psrsearch/datatable/plots?member_id=' + member_id + '&view=' + view},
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

