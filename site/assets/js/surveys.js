$(document).ready( function () {
    $('#survey_list').DataTable();


    $('#survey-requests').DataTable( {
		paging: true,
        pagingType: 'numbers',
        pageLength: 50,
		searching: false,
    });
    
    $('#survey-members').DataTable( {
		paging: true,
        pagingType: 'numbers',
        pageLength: 50,
		searching: false,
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
