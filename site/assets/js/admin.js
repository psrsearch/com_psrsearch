$(document).ready( function () {
    jQuery.fn.dataTableExt.afnFiltering.push(
        function( oSettings, aData, iDataIndex ) {
            var iColumn = 3;
            /*
            var iMin = document.getElementById('min').value * 1;
            var iMax = document.getElementById('max').value * 1;
                */
            //console.log('HERE');
            /*
            var iVersion = aData[iColumn] == "-" ? 0 : aData[iColumn]*1;
            if ( iMin === "" && iMax === "" )
            {
                return true;
            }
            else if ( iMin === "" && iVersion < iMax )
            {
                return true;
            }
            else if ( iMin < iVersion && "" === iMax )
            {
                return true;
            }
            else if ( iMin < iVersion && iVersion < iMax )
            {
                return true;
            }
            */
            return true;
        }
    );

    $('#school_list').DataTable( {    });
    $('#team_list').DataTable( {    });
    $('#certification_list').DataTable( {    });
    console.log('init filtering');

} );


$(document).ready( function () {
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


    $('#member_list').DataTable( {
        order: [],
	    columns: [
            { "data": "member_id"},
            { "data": "name",
                searchable: false,
               "render": function(data, type, row) {
                    if (type === 'display') {
                        return "<a href='/psrsearch/admin/members/" + row.member_id + "'>" + row.name + "</a>";
                    }
                    return data;
                }
            },
            { "data": 'lastname' },
            { "data": 'firstname' },
            { "data": 'email', searchable: "true" },
            { "data": 'roles' },
            { "data": 'action',
                orderable: false,
                "render": function(data, type, row) {
                    if (type === 'display') {
                        return  "<a href='/psrsearch/admin/members/impersonate/" + row.member_id + "'> Impersonate </a>"
                    }
                    return 'other';
                }
            }
        ],
		paging: true,
        pagingType: 'numbers',
        pageLength: 25,
		searching: true,
        serverSide: true,
        ajax: { url: '/api/psrsearch/members/list'  },
    })

})


