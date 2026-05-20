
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
    teams_ele = document.getElementById('teams');

    if (s_team) { s_team.disabled = false; }

    if (s_school && s_team && s_submit) { s_submit.hidden = ((s_school.value == "") || (s_team.value == "") ); } 

    if (evt && evt.target.id == 'school-select-student' && s_school.value != '')
    {
        console.log('s_team' + s_team.value);
	    console.log("fetching teams for " + s_school.value);
        fetch_schoolteams(s_school.value);
    }

    if (s_school && s_school.value == '') {
        document.getElementById('role-requested').style.display = 'none';
        document.getElementById('roles').style.display = 'none';
        document.getElementById('teams').style.display = 'none';
        document.getElementById('noteams').style.display = 'none';
        document.getElementById('submit').style.display = 'none';
        document.getElementById('reason').style.display = 'none';
        teams_ele.removeAttribute('data-teams')
    }
    else
    //if (evt && evt.target && evt.target.id == 'school-team')
    if (1) {
        console.log('team selected');

        if (!teams_ele.dataset.teams)  {
            return;
        }
            
        data = JSON.parse(teams_ele.dataset.teams);

        if (s_team) {
            team_id = s_team.value;
        } else if (teams_ele.dataset.team_id) {
            team_id = JSON.parse(teams_ele.dataset.team_id);
        }
        else {
            team_id = 0;
        }

        console.log('data = '); console.log(teams_ele.dataset.teams);
        if ( (data != '') && (data[team_id].member_req || data[team_id].leader_req || data[team_id].mentor_req)) {
            document.getElementById('role-requested').style.display = 'flex';
            document.getElementById('roles').style.display = 'none';
            document.getElementById('submit').style.display = 'none';
        }
        else {
            document.getElementById('roles').style.display = 'flex';
            document.getElementById('reason').style.display = 'flex';
            document.getElementById('submit').style.display = 'inline';
        }

        document.querySelector('#role-member input').disabled = (data[team_id].member) ? true : false;
        document.querySelector('#role-teacher input').disabled = (data[team_id].leader) ? true : false;
        document.querySelector('#role-mentor input').disabled = (data[team_id].mentor) ? true : false;
    }

    /*
    if (!s_school)
    {
        teams_ele = document.getElementById('teams');
        d_teams = document.getElementById('teams')
        d_teams.style.display = 'flex';
        console.log(teams_ele.dataset.teams);
        data = JSON.parse(teams_ele.dataset.teams);
        console.log(data)
        document.querySelector('#role-member input').disabled = (data[s_team.value].member) ? true : false;
        document.querySelector('#role-teacher input').disabled = (data[s_team.value].teacher) ? true : false;
        document.querySelector('#role-mentor input').disabled = (data[s_team.value].mentor) ? true : false;
    }
    */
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
    console.log('join team');
    student_input();
}

function back_or_dashboard()
{
    event.preventDefault();
    console.log('HHEHEHEHEH');
    location.href = '/psrsearch/dashboard';

    if (window.history.length > 0) {
        window.history.go(-1);
    }
    else {
        location.href = '/psrsearch/dashboard';
    }

    return false;
}

function fetch_schoolteams(school_id) {

        var url = "/api/psrsearch/teams/joinableteams/" + school_id;
        var xhr = new XMLHttpRequest();

        document.getElementById('school-team').innerHTML = '';
        xhr.open("GET", url);

        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {

                if (xhr.readyState === 4) {
                        teams = '<option value="" disabled selected>--Please choose an option--</option>';
                        console.log("response=" + xhr.responseText)
                        data = JSON.parse(xhr.responseText);
                        teams_ele = document.getElementById('teams');
                        noteams_ele = document.getElementById('noteams');

                        if (Object.keys(data).length > 0) {
                            teams_ele.style.display = 'flex';
                            noteams_ele.style.display = 'none';
                        }
                        else {
                            teams_ele.style.display = 'none';
                            noteams_ele.style.display = 'flex';
                        }
                        for (var key in data) {
                            value = data[key];
                            sid = value['team_id'];
                             name = value['team_name'];
                            teams = teams + '<option value="' + sid + '">' + name + '</option>' + "\n";
                        }
                        console.log(data);
                        teams_ele.dataset.teams = JSON.stringify(data);
                        document.getElementById('school-team').innerHTML = teams;
                }
        };

        xhr.send();
}

window.addEventListener("pageshow", () => {
    jt = document.getElementById('join-team');
    
    if (jt) { jt.reset() }

    student_input();

 });


 $(document).ready( function () {
     
 $("#leave-team").confirm({
    title:"Leave Team",
    content:"Are you sure you want to leave this team?",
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

$('#myteams').DataTable( {
    paging: false,
    searching: false,
    ordering: false,
    info: false
} );

$('#myrequests').DataTable( {
    paging: false,
    searching: false,
    ordering: false,
    info: false
} );

$('#team_list').DataTable( {    
} );

})
