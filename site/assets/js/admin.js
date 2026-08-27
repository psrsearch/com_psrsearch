// Return the page's CSRF hidden field (rendered by Html::input('token'),
// whose name is a 32-char hex hash and value "1"), so JS-built POSTs can
// carry a valid token.
function pscCsrfField() {
    var fields = document.querySelectorAll('input[type=hidden]');
    for (var i = 0; i < fields.length; i++) {
        if (/^[a-f0-9]{32}$/i.test(fields[i].name)) {
            var inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = fields[i].name;
            inp.value = fields[i].value;
            return inp;
        }
    }
    return null;
}

// Impersonate a member via a detached POST form (avoids nesting a <form> in
// the table's wrapping form, and keeps the CSRF token off the URL).
function pscImpersonate(memberId) {
    var f = document.createElement('form');
    f.method = 'POST';
    f.action = '/psrsearch/admin/members/impersonate/' + memberId;
    var tok = pscCsrfField();
    if (tok) { f.appendChild(tok); }
    document.body.appendChild(f);
    f.submit();
}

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
                        // POST + CSRF token (built in a detached form on click) so
                        // impersonation can't be triggered cross-site via a GET.
                        return "<button type='button' onclick='pscImpersonate(" + row.member_id + ")'>Impersonate</button>";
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


