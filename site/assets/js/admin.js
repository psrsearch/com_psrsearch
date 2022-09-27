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
    members = $('#member_list').DataTable( {    });
    $('#team_list').DataTable( {    });
    $('#certification_list').DataTable( {    });
    console.log('init filtering');

    $('#min, #max').keyup( function() {
        members.draw();
    } );
} );
