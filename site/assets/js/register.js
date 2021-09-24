
$( function() {
    $( "#datepicker" ).datepicker({changeMonth: true, changeYear: true, yearRange: "-100:+0"}).change(function() { student_input() });
  } );


function newschool_input() {

    s_name = document.getElementById('school-name');
    s_address =  document.getElementById('school-address');

    if ((s_name.value.length > 0) && (s_address.value.length > 0)) {
         document.getElementById('submit-teacher').hidden = false;
    }
    else {
         console.log("newschool_input() has not input");
         document.getElementById('submit-teacher').hidden = true;
    }
}

function student_input() {
    s_school = document.getElementById('school-select-student');
    s_rank =  document.getElementById('school-rank');
    s_team =  document.getElementById('school-team');
    s_birthday =  document.getElementById('datepicker');

    if ((s_school.value != "") && (s_rank.value != "") && (s_team.value != "") && (s_birthday.value != "")) {
         document.getElementById('submit-student').hidden = false;
    }
    else {
         document.getElementById('submit-student').hidden = true;
    }
}


function newschool(evt) {

    document.getElementById('school-select').value = "other";
    document.getElementById('schoolinfo').hidden = false;

    return false;
}

function selectschool(evt) {
    school = document.getElementById('school-select').value;

    if (school == 'other') {
    	document.getElementById('schoolinfo').hidden = false;
    }
    else {
        document.getElementById('schoolinfo').hidden = true;
        document.getElementById('submit-teacher').hidden = false;
    }

    return false;
}

function registerAs(evt, memberType) {

    selected = document.getElementById("form").dataset.selected;

    if (selected != null) {
    	document.getElementById('register-' + selected).hidden = true;
    }

    document.getElementById('register-' + memberType).hidden = false;

    document.getElementById("form").dataset.selected = memberType;

    tablinks = document.getElementsByClassName("register-member");

    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" register-active", ""); 
    }

    evt.currentTarget.className =  "register-member register-active";
}

