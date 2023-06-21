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

    survey_id = getDataFromElementById('survey_id', extract = true, json = false);

    $('#survey_list').DataTable();

    $('#survey-requests').DataTable( {
		paging: true,
        pagingType: 'numbers',
        pageLength: 50,
		searching: false,
    });

    $('#survey_member_list').DataTable( {
        order: [],
	    columns: [
            { "data": "name",
               "render": function(data, type, row) {
                    if (type === 'display') {
                        return "<a href='/psrsearch/surveys/" + survey_id + "/manage/member/" + row.member_id + "'>" + row.name + "</a>";
                    }
                    return data;
                }
            },
       		{ "data": 'email' },
            { "data": 'status',
                "render": function(data, type, row) {
                if (type === 'display' && row.member) {
                    return "<span class='chip student'>Member</span>";
                }
                if (type === 'display' && row.owner) {
                    return "<span class='chip admin'>Owner</span>";
                }
                if (type === 'display' && row.manager) {
                    return "<span class='chip teacher'>Manager</span>";
                }

                return "other"; //data;
            }
            },
            { "data": 'actions',
                "render": function(data, type, row) {
                    if (type === 'display' && row.member) {
                        return "<button name='remove' value='" + row.member_id + "'>Remove as member</button>";
                    }
                    if (type === 'display' && row.manager) {
                        return "<button name='demote' value='" + row.member_id + "'>Remove as manager</button>";
                    }
                    if (type === 'display' && !row.manager) {
                        return "<button name='promote' value='" + row.member_id + "'>Add as manager</button>";
                    }
                    if (type === 'display' && !row.member) {
                        return "<button name='approve' value='" + row.member_id + "'>Add as member</button>";
                    }

                    return "other"; // data;
                }
            },
        ],
        //$sql = "SELECT sm.*,m.firstname,m.lastname,m.email FROM psrsearch_surveys_members AS sm, psrsearch_members AS m where sm.member_id=m.member_id AND survey_id=?";
		paging: true,
        pagingType: 'numbers',
        pageLength: 25,
		searching: true,
        serverSide: true,
        ajax: { url: '/api/psrsearch/surveys/' + survey_id +  '/members'  },
    });

    if ($("#survey-om").accessibleMegaMenu) {
    $("#survey-om").accessibleMegaMenu({
        /* prefix for generated unique id attributes, which are required 
           to indicate aria-owns, aria-controls and aria-labelledby */
        uuidPrefix: "accessible-megamenu",
        
        /* css class used to define the megamenu styling */
        menuClass: "nav-menu",
        
        /* css class for a top-level navigation item in the megamenu */
        topNavItemClass: "nav-item",
        
        /* css class for a megamenu panel */
        panelClass: "sub-nav",
        
        /* css class for a group of items within a megamenu panel */
        panelGroupClass: "sub-nav-group",
        
        /* css class for the hover state */
        hoverClass: "hover",
        
        /* css class for the focus state */
        focusClass: "focus",
        
        /* css class for the open state */
        openClass: "open"
    }); }

    if ($("#survey-om").accessibleMegaMenu) {
        $("#delete-survey").confirm({
        title:"Delete confirmation",
        content:"Are you sure you want to delete this survey?",
        buttons: {
            confirm: {
                text: "OK",
                aaction: function() { console.log(this.$target); this.$target.unbind('aaclick'); this.$target.submit(); console.log('hi'); },
                action: function() { return true; }
            },
            cancel: {
                text: "Cancel",
            }
        }
    });
    }

} );
