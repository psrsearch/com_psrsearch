$(document).ready( function () {

	team_id = getDataFromElementById('team_id', extract = true, json = false);
	view = getDataFromElementById('view', extract = true, json = false);
    member_id = getDataFromElementById('member_id', extract = true, json = false);

	$('#member_plot_list').DataTable( {
    	    order: [],
	        columns: [
	            { 
                    "data": 'plot_id',
			        "render": function(data, type, row) {
                        if (type === 'display') {
                            return "<a href='/psrsearch/plots/view/" + row.plot_id + "'>" + row.plot_id + "</a>";
                        }
                        return data;
                    }
                },
    		    { 
                    "data": "member_id",
                    "render": function(data, type, row) {
                        if (type === 'display') {
                            return "<a href='/psrsearch/activity/" + row.member_id + "'>" + row.member + "</a>";
                        }
                        return data;
		            }
	            },
    		    { 
                    "data": 'created' 
                },
    		    {
                    "data": "ra",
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
    		    { 
                    "data": "dec",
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
    		    { 
                    "data": "mjd",
                    "render": function(data, type, row) {
                        if (type === 'display') {
                            return parseFloat(row.mjd).toFixed(0);
                        }
                        return data;
                    }
                },
    		    { 
                    "data": "period",
                    "render": function(data, type, row) {
                        if (type === 'display') { 
                            return parseFloat(row.period).toFixed(3);
                        }
                        return data;
                    } 
                },
    		    { 
                    "data": "DM",
                    "render": function(data, type, row) {
                        if (type === 'display') { 
                            return parseFloat(row.DM).toFixed(1);
                        }
                        return data;
                    } 
                },
    		    { 
                    "data": "chi2" 
                },
    		    { 
                    "data": "profile" 
                },
    		    { 
                    "data": "subints" 
                },
    		    { 
                    "data": "subbands" 
                },
    		    { 
                    "data": "DMcurve" 
                },
    		    { 
                    "data": "rfi" 
                },
    		    { 
                    "data": "known" 
                },
    		    { 
                    "data": "comment" 
                }
  		    ],
		    paging: true,
            pagingType: 'numbers',
            pageLength: 50,
		    searching: false,
            serverSide: true,
		    ajax: { url: '/api/psrsearch/datatable/plots?team_id=' + team_id + '&view=' + view + '&member_id=' + member_id },
        });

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
        }  ,
        { "data": "member",
                    "render": function(data, type, row) {
                if (type === 'display') {
                    return "<a href='/psrsearch/teams/" + team_id + "/" + row.member_id + "'>" + row.member + "</a>";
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
                    return parseFloat(row.period).toFixed(3);
                }
                return data;
            } },
        { "data": "DM",
            "render": function(data, type, row) {
                 if (type === 'display') { 
                    return parseFloat(row.DM).toFixed(1);
                }
                return data;
            } },
        { "data": "chi2" },
        { "data": "profile" },
        { "data": "subints" },
        { "data": "subbands" },
        { "data": "DMcurve" },
        { "data": "rfi" },
        { "data": "known" },
        { "data": "comment" }
      ],
    paging: true,
    pagingType: 'numbers',
    pageLength: 50,
    searching: false,
    serverSide: true,
    ajax: { url: '/api/psrsearch/datatable/plots?team_id=' + team_id + '&view=' + view },
});

$('#team_plot_list').DataTable( {
    order: [],
columns: [
    { "data": 'plot_id',
    "render": function(data, type, row) {
            if (type === 'display') {
                return "<a href='/psrsearch/plots/view/" + row.plot_id + "'>" + row.plot_id + "</a>";
            }
            return data;
        }
    }  ,
    { "data": "member",
                "render": function(data, type, row) {
            if (type === 'display') {
                return "<a href='/psrsearch/teams/" + team_id + "/" + row.member_id + "'>" + row.member + "</a>";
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
                return parseFloat(row.period).toFixed(3);
            }
            return data;
        } },
    { "data": "DM",
        "render": function(data, type, row) {
             if (type === 'display') { 
                return parseFloat(row.DM).toFixed(1);
            }
            return data;
        } },
    { "data": "chi2" },
    { "data": "profile" },
    { "data": "subints" },
    { "data": "subbands" },
    { "data": "DMcurve" },
    { "data": "rfi" },
    { "data": "known" },
    { "data": "comment" }
  ],
    paging: true,
    pagingType: 'numbers',
    pageLength: 50,
    searching: false,
    serverSide: true,
    ajax: { url: '/api/psrsearch/datatable/plots?team_id=' + team_id + '&view=' + view },
});


$('#team_member_summary').DataTable( {
        paging: false

    });

} );

function padLeadingZeros(num, size) {
    var s = num+"";
    while (s.length < size) s = "0" + s;
    return s;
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

