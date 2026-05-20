$(document).ready( function () {

	survey_alias = getDataFromElementById('survey_alias', extract = true, json = false);
	survey_id = getDataFromElementById('survey_id', extract = true, json = false);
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
                "data": "member",
                "render": function(data, type, row) {
                    if (type === 'display') {
                        if (row.member_id != member_id) {
                            return "<a href='/psrsearch/surveys/" + survey_alias + "/plots/" + view +  "/" + row.member_id + "'>" + row.member + "</a>";
                        } else {
                            return row.member;
                        }
                    }
                    return data;
                }
            },
            { 
                "data": 'created' 
            },
            { 
                "data": "ra",
                "render": function(data, type, row) 
                {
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
                "data": "profile",
                "Name": "Subplot 1" 
            },
            { 
                "data": "subints",
                "Name": "Subplot 2" 
            },
            { 
                "data": "subbands",
                "Name": "Subplot 3" 
            },
            { 
                "data": "DMcurve",
                "Name": "Subplot 4" 
            },
            { 
                "data": "score",
	            "name": "Score" ,
	            "render": function(data, type, row) {
		            /*score = 0
		            if (row.profile != undefined) { score += row.profile }
		            if (row.subints != undefined) { score += row.subints }
		            if (row.subbands != undefined) { score += row.subbands }
		            if (row.dmcurve != undefined) { score += row.dmcurve } */
		            return row.score;
	            }
	        },
	        {
                data: null,
                name: "Grade",
                title: "Grade",
                render:
                    function(data, type, row) {
                        if (row.rfi== '1') {
                            return "RFI";
                        }
                        if (row.maybe == '1') {
                            return "Maybe";
                        }
                        if (row.new == '1') {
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
                "data": "comment" 
            }
        ],
        paging: true,
        pagingType: 'numbers',
        pageLength: 50,
        searching: false,
        serverSide: true,
        ajax: { url: '/api/psrsearch/datatable/plots?survey_id=' + survey_id + '&member_id=' + member_id + '&view=' + view },
        //ajax: { url: '/api/psrsearch/datatable/plots?finished_plots=1&survey_id=' + survey_id + '&view=' + view },
    } );


    $('#survey_plot_list').DataTable( {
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
                "data": "ra",
                "render": function(data, type, row) 
                {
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
                "data": "profileavg",
                "Name": "Subplot 1" 
            },
            { 
                "data": "subintsavg",
                "Name": "Subplot 2" 
            },
            { 
                "data": "subbandsavg",
                "Name": "Subplot 3" 
            },
            { 
                "data": "DMcurveavg",
                "Name": "Subplot 4" 
            },
            { 
                "data": "scoreavg",
	            "name": "Score" ,
	            "render": function(data, type, row) {
		            /*score = 0
		            if (row.profile != undefined) { score += row.profile }
		            if (row.subints != undefined) { score += row.subints }
		            if (row.subbands != undefined) { score += row.subbands }
		            if (row.dmcurve != undefined) { score += row.dmcurve } */
		            return row.scoreavg;
	            }
	        },
	        {
                data: null,
                name: "Grade",
                title: "Grade",
                render:
                    function(data, type, row) {
                        if (row.rfi_grade== '1') {
                            return "RFI";
                        }
                        if (row.maybe_grade == '1') {
                            return "Maybe";
                        }
                        if (row.new_grade == '1') {
                            return "New";
                        }
                        if (row.known_grade != "0" && row.known_grade != null) {
                            if (row.known_grade == "1") {
                                return "Known";
                            } else {
                                return "Known";
                                //return "Known<br>(" + row.known + ")"; 
                            }
                        }
                        if (row.noise_grade == '1') {
                            return "Noise";
                        }
                        return "No Grade";
                    }
            },          
            { 
                "data": "count" 
            }
        ],
        paging: true,
        pagingType: 'numbers',
        pageLength: 50,
        searching: false,
        serverSide: true,
        ajax: { url: '/api/psrsearch/datatable/plots?finished_plots=1&survey_id=' + survey_id + '&view=' + view },
    } );


});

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

