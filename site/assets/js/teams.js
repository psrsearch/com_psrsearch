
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

function student_input(evt) {

    s_school = document.getElementById('school-select-student');
    s_team =  document.getElementById('school-team');
    s_submit = document.getElementById('submit-student');

    if (s_team) { s_team.disabled = false; }

    if (s_school && s_team) { s_submit.hidden = ((s_school.value == "") || (s_team.value == "") ); } 

    if (evt && evt.target && evt.target.id == 'school-select-student')
    {
	    console.log("fetching teams for " + evt.target.value);
        fetch_schoolteams(evt.target.value);
    }
}


function newschool(evt) {

    document.getElementById('school-select').value = "other";
    document.getElementById('schoolinfo').hidden = false;
    document.getElementById('school-name').required = true;
    document.getElementById('school-address').required = true;
    return false;
}

function selectschool(evt) {
    school = document.getElementById('school-select').value;

    if (school == 'other') {
    	document.getElementById('schoolinfo').hidden = false;
        document.getElementById('school-name').required = true;
        document.getElementById('school-address').required = true;
    }
    else {
        document.getElementById('schoolinfo').hidden = true;
        document.getElementById('submit-teacher').hidden = false;
        document.getElementById('school-name').required = false;
        document.getElementById('school-address').required = false;
    }

    return false;
}

function joinTeam() {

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
                        teams_ele = document.getElementById('teams');
                        noteams_ele = document.getElementById('noteams');

                        if (data.length > 0) {
                            teams_ele.style.visibility = 'visible';
                            noteams_ele.hidden = true;
                        }
                        else {
                            teams_ele.style.visibility = 'hidden';
                            noteams_ele.hidden = false;
                        }
                        for (var key in data) {
                            value = data[key];
                            sid = value['team_id'];
                             name = value['team_name'];
                            teams = teams + '<option value="' + sid + '">' + name + '</option>' + "\n";
                        }
                        console.log(data);
                        document.getElementById('school-team').innerHTML = teams;
                }
        };

        xhr.send();
}

window.addEventListener("pageshow", () => {
    joinTeam();
 });
