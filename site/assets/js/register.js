
function student_input(evt) {

    s_school = document.getElementById('school-select-student');
    s_rank =  document.getElementById('school-rank');
    s_team =  document.getElementById('school-team');
    s_birthday =  document.getElementById('age');
    s_submit = document.getElementById('submit-student');

    if (s_rank) { s_rank.disabled = (s_school.value == ""); }
    if (s_team && s_rank) { s_team.disabled = (s_rank.value == ""); }

    if (s_school && s_rank && s_team && s_birthday) { s_submit.hidden = ((s_school.value == "") || (s_rank.value == "") || (s_team.value == "") || (!s_birthday.checked)); } 

    if (evt && evt.target && evt.target.id == 'school-select-student')
    {
	    console.log("fetching teams for " + evt.target.value);
        fetch_schoolteams(evt.target.value);
    }
}

// onClick event for 'Add a new organization link'
function newschool(evt) {

    document.getElementById('school-select').value = "other";
    document.getElementById('schoolinfo').hidden = false;
    document.getElementById('school-name').required = true;
    document.getElementById('school-address').required = true;
    return false;
}

function selectschool(evt) {

    if (document.getElementById('school-select').value == 'other') {
    	document.getElementById('schoolinfo').hidden = false;
        document.getElementById('school-name').required = true;
        document.getElementById('school-address').required = true;
    }
    else {
        document.getElementById('schoolinfo').hidden = true;
        //document.getElementById('submit-teacher').hidden = false;
        document.getElementById('school-name').required = false;
        document.getElementById('school-address').required = false;
    }

    return false;
}

function registerAs() {

    memberType = "None";

    tablinks = document.querySelectorAll(".register-member input");

    for (i = 0; i < tablinks.length; i++) {
	if (tablinks[i].checked) {
            memberType = tablinks[i].value;
    	    document.getElementById('student-form').style.display  = (tablinks[i].value == 'student') ? 'inline' : 'none';
    	    document.getElementById('teacher-form').style.display = (tablinks[i].value == 'teacher')  ? 'inline' : 'none';
            
            document.getElementById('help-none').style.display = (tablinks[i].value == 'none')  ? 'flex' : 'none';
    	    document.getElementById('help-student').style.display = (tablinks[i].value == 'student') ? 'flex' : 'none';
    	    document.getElementById('help-teacher').style.display = (tablinks[i].value == 'teacher') ? 'flex' : 'none';
            tablinks[i].parentElement.className = "register-member register-active";
        }
        else {
            tablinks[i].parentElement.className = "register-member";
        }
    }

}

function fetch_schoolteams(school_id) {

        var url = "/api/psrsearch/teams/schoolteams/" + school_id;
        var xhr = new XMLHttpRequest();

        document.getElementById('school-team').innerHTML = '';
        xhr.open("GET", url);

        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {

                if (xhr.readyState === 4) {
                        teams = '<option value="" disabled selected>--Please choose an option--</option>';
                        data = JSON.parse(xhr.responseText);
                        for (var key in data) {
                                value = data[key];
				sid = value['team_id'];
         			name = value['team_name'];
                                teams = teams + '<option value="' + sid + '">' + name + '</option>' + "\n";
                        }
                        //console.log(data);
                        document.getElementById('school-team').innerHTML = teams;
                }
    		document.getElementById('help-student').hidden = true;
        };

        xhr.send();
}

window.addEventListener("pageshow", () => {
    registerAs();
 });
