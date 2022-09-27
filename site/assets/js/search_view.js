jQuery.noConflict();

jQuery(function() {
	jQuery('#startDate').datepicker({ dateFormat: 'yy-mm-dd'});
});

jQuery(function() {
	jQuery('#endDate').datepicker({ dateFormat: 'yy-mm-dd'});
});

jQuery(document).ready(function(){
        console.log("plot search js started");
	var formObject = jQuery("form#plotSearch");
	var reqElems = formObject.find(".req");
	var submitButton = formObject.find("button[name='submit']");	
	var i;

	var searchFormObject = jQuery("form#compositeSearch");
	var searchSubmit = searchFormObject.find("button[name='submit']");
	var allOrNone = false; // searchFormObject.find(".AON");

	var searchKind=0;
	searchSubmit.on("click", function(event){
		console.log("composite click event");
		var validationError = 0;

		for(i=0;i<allOrNone.length;i++){
			if(!isEmpty(allOrNone[i])) {
				searchKind=1;
			}
			(jQuery(allOrNone[i]).parents(".form-group")).removeClass("has-empty-error");
		}
		if(searchKind){
			for(i=0;i<allOrNone.length;i++){
				if(isEmpty(allOrNone[i])){
					validationError = 1;
					(jQuery(allOrNone[i]).parents(".form-group")).addClass("has-empty-error");
				}
			}
			searchType = searchFormObject.find("input[name='searchKind']");
			searchType.val("complex");
		}
		else{
			searchType = searchFormObject.find("input[name='searchKind']");
			searchType.val("simple");
		}
		if(validationError)
			event.preventDefault();
	});


	submitButton.on("click",function(event){
		console.log("submit click event");
		var validationError = 0;
		//check for empty fields
		for(i=0;i<reqElems.length;i++)
		{
			if (isEmpty(reqElems[i])){
				validationError = 1;
				(jQuery(reqElems[i]).parents(".form-group")).addClass("has-empty-error");
			}else
				(jQuery(reqElems[i]).parents(".form-group")).removeClass("has-empty-error");
		}
		if(validationError) {
			event.preventDefault();
		}
	});

	var isEmpty = function(obj){
		var val = obj.value;
		if(val=="")	return true;

		if(jQuery.trim(val).length == 0)
			return true;
		else
			return false;
	};

});
