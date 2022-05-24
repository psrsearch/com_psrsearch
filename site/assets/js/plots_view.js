function clear_page() {

    document.getElementById('telescope').innerHTML = '';
    //document.getElementById('centralfreq').innerHTML = '';
    document.getElementById('ra').innerHTML = '';
    document.getElementById('dec').innerHTML = '';
    document.getElementById('odate').innerHTML = '';
    document.getElementById('mjd').innerHTML = '';

    if (period_element = document.getElementById('period')) {
        period_element.innerHTML = '';
    }

    if (dm_element = document.getElementById('dm')) {
        dm_element.innerHTML = '';
    }

    if (pdot_element = document.getElementById('pdot')) {
        pdot_element.innerHTML = '';
    }

    if (chi2_element = document.getElementById('chi2')) {
        chi2_element.innerHTML = '';
    }

    if (sigma_element = document.getElementById('sigma')) {
        sigma_element.innerHTML = '';
    }

    if (score_element = document.getElementById('score')) {
        score_element.innerHTML = '';
    }
    document.getElementById('gdm').innerHTML = ' ';
    document.getElementById('pss').innerHTML = '';
    document.getElementById('plotid').innerHTML = '';
    //document.getElementById('chart1').innerHTML = '<svg width="336" height="346">';
    //document.getElementById('chart2').innerHTML = '<svg width="336" height="346">';
    //document.getElementById('chart3').innerHTML = '<svg width="336" height="346">';
    //document.getElementById('chart4').innerHTML = '<svg width="336" height="346">';
}

function update_page(data) {
	clear_page();
	psr_meta('meta', data['meta'], data['id'])

    if (!('spp' in data)) {
    	psr_profile_plot('#chart1', 60, 60, data['profile'])
    	psr_tvp_plot('#chart2', 60, 60, data['TvP'])
    	psr_fvp_plot('#chart3', 60, 60, data['meta']['lowfreq'], data['meta']['highfreq'], data['FvP'])
    	psr_dmcurve_plot('#chart4', 60, 60, data['DMc'], data['meta']['lowdm'], data['meta']['highdm'])
    }
    else
    {
        psr_snr_histo('#chart1', 60, 80, data['spp'])
        psr_dm_histo('#chart2', 60, 80, data['spp'])
        psr_sigma_vs_dm('#chart3',60, 80, data['spp'])
        psr_dm_vs_time('#chart4', 190, 50, data['spp'])       
    }

	if (document.getElementById('grade') == undefined) return;
	document.getElementById('plot_id').value = data['id'];

	//psr_maybeapulsar_svg('yg-maybea-button')
	//psr_isapulsar_svg('yg-pulsar-button')
	psr_rfi_svg('yg-rfi-button')
	psr_noise_svg('yg-noise-button')
	psr_isapulsar_svg('yg-isknown-button')
	psr_newpulsar_svg('yg-newpulsar-button')

	psr_notapulsar_svg('notapulsar1','notapulsar1')
	psr_isapulsar_svg('isapulsar1')
	psr_maybeapulsar_svg('maybeapulsar1')
	psr_notapulsar_svg('notapulsar2','notapulsar2')
	psr_isapulsar_svg('isapulsar2')
	psr_maybeapulsar_svg('maybeapulsar2')
	psr_notapulsar_svg('notapulsar3','notapulsar3')
	psr_isapulsar_svg('isapulsar3')
	psr_maybeapulsar_svg('maybeapulsar3')
	psr_notapulsar_svg('notapulsar4','notapulsar4')
	psr_isapulsar_svg('isapulsar4')
	psr_maybeapulsar_svg('maybeapulsar4')
    copylink_svg('copyplotlink')
    document.getElementById('b-notapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-maybeapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-isapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-notapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-maybeapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-isapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-notapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-maybeapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-isapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-notapulsar4').onclick = function() { update_grade('DM'); };
	document.getElementById('b-maybeapulsar4').onclick = function() { update_grade('DM'); };
	document.getElementById('b-isapulsar4').onclick = function() { update_grade('DM'); };

	document.getElementById('b-noise').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-rfi').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-newpulsar').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-knownpulsar').onclick = function() { update_plottype('plotType'); };
    document.getElementById('skip').onclick= function() { skip_plot(data['id']); };

    document.getElementById('r-notapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('comment').addEventListener('focus', onfocus_grade);
    document.getElementById('known').addEventListener('focus', onfocus_grade);
    document.getElementById('submitit').addEventListener('focus', onfocus_grade);
    document.getElementById('skip').addEventListener('focus', onfocus_grade);
    document.getElementById('r-noise').addEventListener('focus', onfocus_grade);
    document.getElementById('r-rfi').addEventListener('focus', onfocus_grade);
    document.getElementById('r-knownpulsar').addEventListener('focus', onfocus_grade);
    document.getElementById('r-newpulsar').addEventListener('focus', onfocus_grade);

    document.getElementById('r-notapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('comment').addEventListener('blur', onblur_grade);
    document.getElementById('known').addEventListener('blur', onblur_grade);
    document.getElementById('submitit').addEventListener('blur', onblur_grade);
    document.getElementById('skip').addEventListener('blur', onblur_grade);
    document.getElementById('r-noise').addEventListener('blur', onblur_grade);
    document.getElementById('r-rfi').addEventListener('blur', onblur_grade);
    document.getElementById('r-knownpulsar').addEventListener('blur', onblur_grade);
    document.getElementById('r-newpulsar').addEventListener('blur', onblur_grade);

    document.getElementById('known').addEventListener('input', update_form_elements);
    
  	Mousetrap.bind('1', function() { focus_grade('profile');});
	Mousetrap.bind('2', function() { focus_grade('subints');});
	Mousetrap.bind('3', function() { focus_grade('subbands');});
	Mousetrap.bind('4', function() { focus_grade('DM');});
	Mousetrap.bind('5', function() { focus_grade('plotType');});
	Mousetrap.bind('6', function() { focus_block('known'); return false;});
	Mousetrap.bind('7', function() { focus_block('comment'); return false;});
	Mousetrap.bind('8', function() { focus_block('submitit');});
	Mousetrap.bind('9', function() { focus_block('skip');});

    Mousetrap.bind('z', function() { set_grade('noise')})
    Mousetrap.bind('r', function() { set_grade('rfi') })
    Mousetrap.bind('w', function() { set_grade('newpulsar') })
    Mousetrap.bind('k', function() { set_grade('known');})
    Mousetrap.bind('n', function() { set_grade('not');})
    Mousetrap.bind('m', function() { set_grade('maybe');})
    Mousetrap.bind('p', function() { set_grade('is');})

	Mousetrap.bind(['enter','f'], function() { submit_plot(); return false; });
    Mousetrap.bind('s', function() { skip_plot(data['id']);});

    focus_grade('profile');
}

function update_spp_page(data) {
	clear_page();
//	psr_spp_meta('meta', data['meta'], data['id'])
psr_snr_histo('#chart1', 60, 60, data['spp'])
psr_dm_histo('#chart2', 60, 60, data['spp'])
psr_sigma_vs_dm('#chart3', 60, 60, data['spp'])
psr_dm_vs_time('#chart4', 240, 60, data['spp'])

	document.getElementById('plot_id').value = data['id'];

	psr_rfi_svg('yg-rfi-button')
	psr_noise_svg('yg-noise-button')
	psr_isapulsar_svg('yg-isknown-button')
	psr_newpulsar_svg('yg-newpulsar-button')

	psr_notapulsar_svg('notapulsar1','notapulsar1')
	psr_isapulsar_svg('isapulsar1')
	psr_maybeapulsar_svg('maybeapulsar1')
	psr_notapulsar_svg('notapulsar2','notapulsar2')
	psr_isapulsar_svg('isapulsar2')
	psr_maybeapulsar_svg('maybeapulsar2')
	psr_notapulsar_svg('notapulsar3','notapulsar3')
	psr_isapulsar_svg('isapulsar3')
	psr_maybeapulsar_svg('maybeapulsar3')
	psr_notapulsar_svg('notapulsar4','notapulsar4')
	psr_isapulsar_svg('isapulsar4')
	psr_maybeapulsar_svg('maybeapulsar4')
    copylink_svg('copyplotlink')
    document.getElementById('b-notapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-maybeapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-isapulsar1').onclick = function() { update_grade('profile'); };
	document.getElementById('b-notapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-maybeapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-isapulsar2').onclick = function() { update_grade('subints'); };
	document.getElementById('b-notapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-maybeapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-isapulsar3').onclick = function() { update_grade('subbands'); };
	document.getElementById('b-notapulsar4').onclick = function() { update_grade('DM'); };
	document.getElementById('b-maybeapulsar4').onclick = function() { update_grade('DM'); };
	document.getElementById('b-isapulsar4').onclick = function() { update_grade('DM'); };

	document.getElementById('b-noise').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-rfi').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-newpulsar').onclick = function() { update_plottype('plotType'); };
	document.getElementById('b-knownpulsar').onclick = function() { update_plottype('plotType'); };
    document.getElementById('skip').onclick= function() { skip_plot(data['id']); };

    document.getElementById('r-notapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-notapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybeapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar1').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar2').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar3').addEventListener('focus', onfocus_grade);
    document.getElementById('r-isapulsar4').addEventListener('focus', onfocus_grade);
    document.getElementById('comment').addEventListener('focus', onfocus_grade);
    document.getElementById('known').addEventListener('focus', onfocus_grade);
    document.getElementById('submitit').addEventListener('focus', onfocus_grade);
    document.getElementById('skip').addEventListener('focus', onfocus_grade);
    document.getElementById('r-noise').addEventListener('focus', onfocus_grade);
    document.getElementById('r-rfi').addEventListener('focus', onfocus_grade);
    document.getElementById('r-knownpulsar').addEventListener('focus', onfocus_grade);
    document.getElementById('r-newpulsar').addEventListener('focus', onfocus_grade);

    document.getElementById('r-notapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-notapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybeapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar1').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar2').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar3').addEventListener('blur', onblur_grade);
    document.getElementById('r-isapulsar4').addEventListener('blur', onblur_grade);
    document.getElementById('comment').addEventListener('blur', onblur_grade);
    document.getElementById('known').addEventListener('blur', onblur_grade);
    document.getElementById('submitit').addEventListener('blur', onblur_grade);
    document.getElementById('skip').addEventListener('blur', onblur_grade);
    document.getElementById('r-noise').addEventListener('blur', onblur_grade);
    document.getElementById('r-rfi').addEventListener('blur', onblur_grade);
    document.getElementById('r-knownpulsar').addEventListener('blur', onblur_grade);
    document.getElementById('r-newpulsar').addEventListener('blur', onblur_grade);

    document.getElementById('known').addEventListener('input', update_form_elements);
    
  	Mousetrap.bind('1', function() { focus_grade('profile');});
	Mousetrap.bind('2', function() { focus_grade('subints');});
	Mousetrap.bind('3', function() { focus_grade('subbands');});
	Mousetrap.bind('4', function() { focus_grade('DM');});
	Mousetrap.bind('5', function() { focus_grade('plotType');});
	Mousetrap.bind('6', function() { focus_block('known'); return false;});
	Mousetrap.bind('7', function() { focus_block('comment'); return false;});
	Mousetrap.bind('8', function() { focus_block('submitit');});
	Mousetrap.bind('9', function() { focus_block('skip');});

    Mousetrap.bind('z', function() { set_grade('noise')})
    Mousetrap.bind('r', function() { set_grade('rfi') })
    Mousetrap.bind('w', function() { set_grade('newpulsar') })
    Mousetrap.bind('k', function() { set_grade('known');})
    Mousetrap.bind('n', function() { set_grade('not');})
    Mousetrap.bind('m', function() { set_grade('maybe');})
    Mousetrap.bind('p', function() { set_grade('is');})

	Mousetrap.bind(['enter','f'], function() { submit_plot(); return false; });
    Mousetrap.bind('s', function() { skip_plot(data['id']);});

//    focus_grade('profile');
}



function submit_plot() {
    submit = document.getElementById('submitit')
    form = document.getElementById("grade")
    if (submit.style.visibility == 'visible') {
        submit.click()
//        form.submit(); // HTMLFormElement.prototype.submit.call(form)  // workaround the fact we named the button "submit"
    } else {
        alert('DONT SUBMIT')

    }
  
}

function set_grade(grade) {

    if (grade == 'known') {
        document.getElementById('r-knownpulsar').checked = true
        update_plottype('plotType');
        setTimeout("document.getElementById('known').focus()",100); // if done synchronously it will fail when first making box visible
        return
    }

    if (grade == 'noise') {
        document.getElementById('r-noise').checked = true
        update_plottype('plotType');
        document.getElementById('submitit').focus()
        return  
    }

    if (grade == 'rfi') {
        document.getElementById('r-rfi').checked = true
        update_plottype('plotType');
        document.getElementById('submitit').focus()
        return  
    }

    if (grade == 'newpulsar') {
        document.getElementById('r-newpulsar').checked = true
        update_plottype('plotType');
        document.getElementById('submitit').focus()
        return  
    }

    profile = document.getElementById('profile-plot');

    if (profile.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar1').checked = true
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar1').checked = true
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar1').checked = true
        }

        focus_grade('subints');
        
        return
    }

    subints = document.getElementById('subints-plot');

    if (subints.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar2').checked = true
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar2').checked = true
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar2').checked = true
        }

        focus_grade('subbands');     

        return
    }

    subbands = document.getElementById('subbands-plot');

    if (subbands.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar3').checked = true
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar3').checked = true
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar3').checked = true
        }

        focus_grade('DM');     

        return
    }
    
    dm = document.getElementById('DM-plot');

    if (dm.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar4').checked = true
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar4').checked = true
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar4').checked = true
        }

        focus_grade('plotType');

        return
    }
}


function update_plottype(name) {
    eles =  document.getElementsByName(name);

    for (var i =0; i < eles.length; i++) {
        p = eles[i].parentElement;

        if (eles[i].checked) {
            p.setAttribute('class','grade-option grade-selected');
            if (eles[i].id == 'r-knownpulsar') {
                 document.getElementById('knownpulsar').style.visibility = 'visible';
            } else {
                 document.getElementById('knownpulsar').style.visibility = 'hidden';
                 document.getElementById('known').value = '';
            }
	}
	else {
            p.setAttribute('class','grade-option');
	}

    }
    update_form_elements();
}


function onfocus_grade(event) {

   if (this.name == "profile") {
        document.getElementById('profile-plot').style.borderColor = "black";
   }
   else if (this.name == "subints") {
        document.getElementById('subints-plot').style.borderColor = "black";
   }
   else if (this.name == "subbands") {
        document.getElementById('subbands-plot').style.borderColor = "black";
   }
   else if (this.name == "DM") {
        document.getElementById('DM-plot').style.borderColor = "black";
   }
   else if (this.name == "plotType") {
        document.getElementById('plot-type').style.borderColor = "black";
   }
   else if (this.name == "pulsarType") {
    document.getElementById('pulsar-type').style.borderColor = "black";
   }
   else if (this.name == "comment") {
    document.getElementById('comments').style.borderColor = "black";
   }
   else if (this.name == "known") {

    document.getElementById('knownpulsar').style.borderColor = "black";
   }
   else if (this.name == "submit") {
    document.getElementById('submitit').style.borderColor = "black";
   }
   else if (this.name == "skip") {
    document.getElementById('skip').style.borderColor = "black";
   }
}
function onblur_grade(event) {

   if (this.name == "profile") {
        document.getElementById('profile-plot').style.borderColor = "white";
   }
   else if (this.name == "subints") {
        document.getElementById('subints-plot').style.borderColor = "white";
   }
   else if (this.name == "subbands") {
        document.getElementById('subbands-plot').style.borderColor = "white";
   }
   else if (this.name == "DM") {
        document.getElementById('DM-plot').style.borderColor = "white";
   }
   else if (this.name == "plotType") {
        document.getElementById('plot-type').style.borderColor = "white";
   }
   else if (this.name == "pulsarType") {
        document.getElementById('pulsar-type').style.borderColor = "white";
   }
   else if (this.name == "comments") {
        document.getElementById('comments').style.borderColor = "white";
   }
   else if (this.name == "comment") {
    document.getElementById('comments').style.borderColor = "white";
   }
   else if (this.name == "known") {
    document.getElementById('knownpulsar').style.borderColor = "white";
   }
   else if (this.name == "submit") {
    document.getElementById('submitit').style.borderColor = "white";
   }
   else if (this.name == "skip") {
    document.getElementById('skip').style.borderColor = "white";
   }
}

function focus_grade(name) {

    focus = false;
    eles =  document.getElementsByName(name);

    for (var i =0; i < eles.length; i++) {
        if (eles[i].checked) {
            eles[i].focus();
            focus = true;
	}
    }

    if (!focus) {
        eles[0].focus();
    }
}

function focus_block(name) {

    document.getElementById(name).focus();

}

function update_grade(name) {

    eles =  document.getElementsByName(name);

    for (var i =0; i < eles.length; i++) {
        p = eles[i].parentElement;

        if (eles[i].checked) {
            p.setAttribute('class','grade-option grade-selected');
	}
	else {
            p.setAttribute('class','grade-option');
	}
    }

    update_form_elements();
}


function update_form_elements()
{
   var submit = document.getElementById('submitit');
   var known = document.getElementById("known");
   var profile = document.querySelector('input[name="profile"]:checked');
   var subints = document.querySelector('input[name="subints"]:checked');
   var subbands = document.querySelector('input[name="subbands"]:checked');
   var DM = document.querySelector('input[name="DM"]:checked');
   var plotType = document.querySelector('input[name="plotType"]:checked');
   var pulsarType = document.querySelector('input[name="pulsarType"]:checked');

   if (!profile || !subints || !subbands || !DM) {
	submit.style.visibility = 'hidden';
   }
   else if (plotType && ((plotType.value == 1) || (plotType.value == 2) || (plotType.value == 3))) {
	submit.style.visibility = 'visible';
   }
   else {
       if (plotType && ((plotType.value == 4)) && (known.value.length > 0)) {
         submit.style.visibility = 'visible';   
       } else {
	      submit.style.visibility = 'hidden';
       }
   }
   if (plotType && (plotType.value == 4)) {
       document.getElementById('knownpulsar').style.visibility = 'visible';
   } else {
    document.getElementById('knownpulsar').style.visibility = 'hidden';
    document.getElementById('known').value = '';

   }


}

function mjd_to_datetime(mjd) {
    jd  = mjd + 2400000.5
    jdm = jd + 0.5 
    I   = Math.trunc(jdm);
    F   = jdm - I;
    A   = Math.trunc((I - 1867216.25)/36524.25)
    B   = (I > 2299160) ? I + 1 + A - Math.trunc(A / 4.0) : I
    C   = B + 1524
    D   = Math.trunc((C - 122.1) / 365.25)
    E   = Math.trunc(365.25 * D)
    G   = Math.trunc((C - E) / 30.6001)
    dayf = C - E + F - Math.trunc(30.6001 * G)

    month = (G < 13.5) ? G - 1 : G - 13
    year  = (month > 2.5) ? D - 4716 : D - 4715

    day = Math.trunc(dayf)

    hourf =  (dayf - day) * 24.0

    hour = Math.trunc(hourf)

    minutef = (hourf - hour) * 60.0

    minute = Math.trunc(minutef)

    secondsf = (minutef - minute) * 60.0

    return [year, month, day, hour, minute, secondsf]
}

function padLeadingZeros(num, size) {
    var s = num+"";
    while (s.length < size) s = "0" + s;
    return s;
}

function psr_meta(element, meta, id) {
    console.log(meta);
    [year, month, day, hour, minute, secondsf] = mjd_to_datetime(meta['MJD']);

    if ('telescope' in meta) {
        document.getElementById('telescope').innerHTML = meta['telescope'];
        //document.getElementById('centralfreq').innerHTML = ((meta['lowfreq'] + meta['highfreq']) / 2.0).toPrecision(6) + " Mhz";
    }

    if ('ra_hms' in meta) {
        arr = meta['ra_hms'].split(':');
        ra_h = $.trim(arr[0]) + ":";
        ra_m = $.trim(arr[1]) + ":";
        ra_s = Math.trunc( parseFloat($.trim(arr[2])) );   
        document.getElementById('ra').innerHTML = ra_h + ra_m + padLeadingZeros(ra_s,2);
    }

    if ('dec_dms' in meta) {
        arr = meta['dec_dms'].split(':');
        dec_d = $.trim(arr[0]) + ":";
        dec_m = $.trim(arr[1]) + ":";
        dec_s = Math.trunc( parseFloat($.trim(arr[2])) );    
        document.getElementById('dec').innerHTML = dec_d + dec_m + padLeadingZeros(dec_s,2);
    }

    if ('sigma' in meta) {
      sigma = meta['sigma']; //.toPrecision(4);
      document.getElementById('sigma').innerHTML = sigma;
    }

    document.getElementById('odate').innerHTML = year + "-" + padLeadingZeros(month, 2) + "-" + padLeadingZeros(day, 2)
    //document.getElementById('olength').innerHTML = meta['observation_length'].toPrecision(4) + " s";

    if ('MJD' in meta) {
        document.getElementById('mjd').innerHTML = meta['MJD'].toPrecision(10);
    }

    if ('period' in meta) {
        period = meta['period'] * 1000;
    
        if ('perioderr' in meta) {
            perioderr = meta['perioderr'] * 1000 * 1000;
        }

        document.getElementById('period').innerHTML = period.toFixed(6) + '(' + perioderr.toFixed(0) + ') ms';
    }

    if ('pdot' in meta) {
        pdot = meta['pdot'].toPrecision(3);

        if ('pdoterr' in meta) {
            pdoterr = (meta['pdoterr'] * 1000 * 1000 * 1000.0).toFixed(1);
        }
    
        coefficient = undefined;
        exponent = undefined;

        [coefficient, exponent] = pdot.split('e').map(Number);
 
        if (exponent != undefined) {
            exponent = exponent + 1;
            coefficient = (coefficient / 10).toFixed(1);
            pdot = `${coefficient}(${pdoterr}) x 10<sup>${exponent}</sup>`;
        }

        document.getElementById('pdot').innerHTML = pdot ;
    }

    if ('bestdm' in meta) {
        document.getElementById('dm').innerHTML = meta['bestdm'].toFixed(3) + ' pc/cm<sup>-3</sup>';
    }

    if ('redchisqr' in meta) {
        document.getElementById('chi2').innerHTML = meta['redchisqr']; // .toPrecision(4);
    }

    if ('N_sample' in meta) {
        document.getElementById('nsample').innerHTML = meta['N_sample']; // .toPrecision(4);
    }

    if ('T_sample' in meta) {
        tsample = document.getElementById('tsample');
        if (tsample) {
            tsample.innerHTML = meta['T_sample']; // .toPrecision(4);
        }
    }

    if ('cfreq' in meta) {
        document.getElementById('cfreq').innerHTML = meta['cfreq']; // .toPrecision(4);
    }

    document.getElementById('plotid').innerHTML = id;

    if ('peace_score' in meta) {
        document.getElementById('score').innerHTML = meta['peace_score'].toPrecision(4);
    }

    fetch_gdm(meta['ra_d'], meta['dec_d'], meta['bestdm'], 'ymw16');
    fetch_pss(meta['ra_d'], meta['dec_d'], "2.0", meta['bestdm'], '10.0');
}

function psr_noise_svg(element) {
  document.getElementById(element).innerHTML = '<svg version="1.1" id="svg-rfi" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 40 40" xml:space="preserve"><style>.st0{fill:#4a505a}</style><circle id="Ellipse_1" class="st0" cx="8" cy="9" r="3"/><circle id="Ellipse_2" class="st0" cx="3" cy="19" r="3"/><circle id="Ellipse_3" class="st0" cx="16" cy="17" r="3"/><circle id="Ellipse_4" class="st0" cx="13" cy="27" r="3"/><circle id="Ellipse_5" class="st0" cx="24" cy="8" r="3"/><circle id="Ellipse_6" class="st0" cx="30" cy="15" r="3"/><circle id="Ellipse_7" class="st0" cx="24" cy="22" r="3"/><circle id="Ellipse_8" class="st0" cx="4" cy="31" r="3"/><circle id="Ellipse_9" class="st0" cx="24" cy="33" r="3"/><circle id="Ellipse_10" class="st0" cx="37" cy="26" r="3"/><circle id="Ellipse_11" class="st0" cx="13" cy="37" r="3"/><circle id="Ellipse_12" class="st0" cx="33" cy="3" r="3"/><circle id="Ellipse_13" class="st0" cx="16" cy="3" r="3"/><circle id="Ellipse_14" class="st0" cx="33" cy="37" r="3"/></svg>'
}

function psr_rfi_svg(element) {
  document.getElementById(element).innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 45 53" xml:space="preserve"><style>.st0{fill:none;stroke:#707071;stroke-width:2;stroke-linecap:round}</style><path id="Line_19" class="st0" d="M1 1v51"/><path id="Line_20" class="st0" d="M18 16v21"/><path id="Line_21" class="st0" d="M10 1v46"/><path id="Line_22" class="st0" d="M27 8v41"/><path id="Line_23" class="st0" d="M44 1v46"/><path id="Line_24" class="st0" d="M35 21v12"/></svg>'
}

function psr_notapulsar_svg(element) {
  document.getElementById(element).innerHTML = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 22 22" xml:space="preserve"><style>.st0{fill:none;stroke:#4a505a;stroke-width:2;stroke-linecap:round}</style><g id="Group_12" transform="translate(-615.086 -1010.086)"><path id="Line_15" class="st0" d="M616.1 1031.1l20-20"/><path id="Line_16" class="st0" d="M616.1 1011.1l20 20"/></g></svg>'
}

function psr_maybeapulsar_svg(element) {
  document.getElementById(element).innerHTML ='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29.6 29.6"><path d="M29.6 28.8c-.1-.3-.2-.5-.4-.7L22 20.9c-.3-.3-.6-.5-.8-.7.4-.6.7-1 .9-1.5.1-.1.2-.2.3-.2.1-.4.2-.7.4-1.1l-.1.1c0-.1.1-.1.1-.2s0-.1.1-.2c0-.5.1-1 .1-1.5.2-2.4-.7-4.8-2.4-6.6-1.7-1.7-4.1-2.6-6.5-2.4-.9.3-1.8.5-2.7.7-.1.1-.3.2-.5.3l-1.5.9c0-.2-.1-.3-.2-.4L1.5.4 1.2.1C.9-.1.4 0 .1.3c0 .1-.1.2-.1.3 0 .4.1.7.4.9l4.8 4.8 3.2 3.2c-.4.5-.7.9-.9 1.4l-.3.3c-.2.5-.4 1-.5 1.5-.1.3-.1.6-.2.9v.7c0 .1 0 .1 0 0v.4c-.1 4.6 3.6 8.4 8.2 8.4h.8c.3-.1.5-.1.8-.1.2-.1.5-.2.8-.2.1-.1.3-.1.4-.2.1 0 .3 0 .4-.1.2-.1.3-.1.5-.2 0-.1 0-.1.1-.2.5-.3 1-.7 1.6-1 .1.1.2.1.2.2L28 29l.3.3c.2.2.6.2.8.1.3 0 .5-.3.5-.6zm-14.9-7.5c-3.6.1-6.6-2.8-6.6-6.4s2.8-6.6 6.4-6.6c3.6-.1 6.6 2.8 6.6 6.4v.1c0 3.6-2.9 6.5-6.4 6.5z" opacity="1.0" fill="#4a505a"/></svg>'
}

function psr_isapulsar_svg(element) {
  document.getElementById(element).innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 78.1 79" style="enable-background:new 0 0 78.1 79;" xml:space="preserve"> <g id="Group_97" transform="translate(49.706 50.682)"> <path id="Path_55" d="M18.6,20.7c-0.5,0-1-0.2-1.3-0.5l-17-17c-0.7-0.7-0.7-1.9,0-2.6s1.9-0.7,2.6,0l0,0l17,17 c0.7,0.7,0.7,1.9,0,2.6C19.6,20.5,19.1,20.7,18.6,20.7L18.6,20.7z"/> </g> <g id="Group_98" transform="translate(8.893 9.87)"> <path id="Path_56" d="M19,21c-0.5,0-1-0.2-1.3-0.5L0.3,3.2c-0.7-0.7-0.8-1.9,0-2.6s1.9-0.8,2.6,0c0,0,0,0,0,0l17.3,17.3 c0.7,0.7,0.7,1.9,0,2.6C19.9,20.8,19.5,21,19,21L19,21z"/> </g> <g id="Group_99" transform="translate(34.361 10.891)"> <path id="Path_57" d="M21.4,33c-1,0-1.9-0.8-1.8-1.9c0-0.8,0.5-1.5,1.2-1.7c6.9-2.4,10.5-10,8-16.9C26.4,5.6,18.8,2,12,4.5 C7.6,6,4.4,9.6,3.5,14.1c-0.2,1-1.2,1.6-2.2,1.4c-1-0.2-1.6-1.2-1.4-2.2c0,0,0,0,0,0c2-9.1,11-14.9,20.2-12.9 c9.1,2,14.9,11,12.9,20.2c-1.3,5.7-5.4,10.4-10.9,12.3C21.8,33,21.6,33,21.4,33z"/> </g> <g id="Group_100" transform="translate(31.45)"> <path id="Path_58" d="M23.2,46.9c-1,0-1.9-0.8-1.9-1.9c0-1,0.8-1.9,1.9-1.9c10.9,0,19.7-8.8,19.7-19.7c0-10.9-8.8-19.7-19.7-19.7 c-10.9,0-19.7,8.8-19.7,19.7c0,0.4,0,0.8,0,1.1c0.1,1-0.6,1.9-1.7,2s-1.9-0.6-2-1.7c0-0.1,0-0.1,0-0.2c0-0.4,0-0.9,0-1.3 C-0.2,10.5,10.3,0,23.2,0s23.5,10.5,23.5,23.5C46.7,36.4,36.2,46.9,23.2,46.9C23.2,46.9,23.2,46.9,23.2,46.9L23.2,46.9z"/> </g> <g id="Group_101" transform="translate(10.477 34.737)"> <path id="Path_59" d="M16.7,33.3c-9.4,0-16.9-7.6-16.9-16.9c0-7.6,5.1-14.3,12.5-16.3c1-0.3,2,0.3,2.3,1.3c0.3,1-0.3,2-1.3,2.3 C6.2,5.6,2,12.8,4,19.9s9.2,11.2,16.2,9.3c4-1.1,7.2-4,8.8-7.8c0.4-0.9,1.5-1.4,2.4-1c0.9,0.4,1.4,1.4,1,2.4 C29.9,29.2,23.6,33.4,16.7,33.3z"/> </g> <g id="Group_102" transform="translate(0 32.062)"> <path id="Path_60" d="M23.2,46.9C10.3,46.8-0.1,36.2,0,23.2C0.1,10.5,10.5,0.1,23.2,0c1,0,1.9,0.8,1.9,1.9c0,1-0.8,1.9-1.9,1.9 c-10.9,0-19.7,8.8-19.7,19.7s8.8,19.7,19.7,19.7S43,34.4,43,23.5c0,0,0,0,0,0c0-1,0.8-1.9,1.9-1.9c1,0,1.9,0.8,1.9,1.9 C46.7,36.4,36.2,46.9,23.2,46.9z"/> </g> <g id="Group_103" transform="translate(21.682 22.819)"> <path id="Path_61" d="M17.5,35.4c-9.8,0-17.7-7.9-17.7-17.7S7.7,0,17.5,0s17.7,7.9,17.7,17.7C35.2,27.5,27.3,35.4,17.5,35.4z M17.5,3.7c-7.7,0-14,6.3-14,14c0,7.7,6.3,14,14,14s14-6.3,14-14C31.5,10,25.2,3.7,17.5,3.7z"/> </g> </svg>';
}

function psr_newpulsar_svg(element) {
  document.getElementById(element).innerHTML = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 126.7 127.7" style="enable-background:new 0 0 126.7 127.7" xml:space="preserve"><path d="M108.6 113c-.7 0-1.5-.3-2-.8L80.4 86c-1.1-1.1-1.1-2.9 0-4s2.9-1.1 4 0l26.1 26.1c1.1 1.1 1.1 2.9 0 4-.5.6-1.2.9-1.9.9zM46.2 50.6c-.7 0-1.5-.3-2-.8L17.5 23.1c-1.1-1.1-1.1-2.9 0-4s2.9-1.1 4 0l26.7 26.7c1.1 1.1 1.1 2.9 0 4-.5.6-1.2.8-2 .8zM89.3 70.6c-1.2 0-2.3-.7-2.7-1.9-.5-1.5.3-3.1 1.7-3.6 8.1-2.9 13.6-10.6 13.6-19.2 0-11.2-9.1-20.4-20.4-20.4-9.5 0-17.9 6.7-19.9 16-.3 1.5-1.9 2.5-3.4 2.2-1.5-.3-2.5-1.9-2.2-3.4 2.6-11.9 13.3-20.5 25.5-20.5 14.4 0 26.1 11.7 26.1 26.1 0 11-7 20.9-17.4 24.6-.3.1-.6.1-.9.1z"/><path d="M87.6 75.3c-1.6 0-2.9-1.3-2.9-2.9s1.3-2.9 2.9-2.9c16.8 0 30.4-13.6 30.4-30.4S104.4 8.7 87.6 8.7 57.2 22.4 57.2 39.1v1.8c.1 1.6-1.1 2.9-2.7 3-1.6.1-2.9-1.1-3-2.7 0-.7-.1-1.4-.1-2.1C51.4 19.2 67.7 3 87.6 3c19.9 0 36.1 16.2 36.1 36.1 0 20-16.2 36.2-36.1 36.2zM45.2 107.9c-14.4 0-26.1-11.7-26.1-26.1 0-11.8 7.9-22.1 19.3-25.2 1.5-.4 3.1.5 3.5 2 .4 1.5-.5 3.1-2 3.5-8.9 2.4-15 10.5-15 19.7 0 11.2 9.1 20.4 20.4 20.4 8.4 0 15.8-5 18.9-12.8.6-1.5 2.3-2.2 3.7-1.6 1.5.6 2.2 2.3 1.6 3.7-4.1 10-13.6 16.4-24.3 16.4z"/><path d="M39.1 124.7C19.2 124.7 3 108.5 3 88.6c0-19.9 16.2-36.1 36.1-36.1 1.6 0 2.9 1.3 2.9 2.9s-1.3 2.9-2.9 2.9c-16.8 0-30.4 13.6-30.4 30.4S22.3 119 39.1 119s30.4-13.6 30.4-30.4c0-1.6 1.3-2.9 2.9-2.9s2.9 1.3 2.9 2.9c0 19.9-16.3 36.1-36.2 36.1z"/><path class="highlighted" d="M55.4 92.8c-1.8 0-3.5-.9-4.5-2.5l-2.8-4.7-5.4-1.2c-2.6-.6-4.3-3-4-5.6l.5-5.4-3.6-4.1c-1.7-2-1.7-4.9 0-6.9l3.6-4.1-.5-5.4c-.3-2.6 1.5-5 4.1-5.6l5.3-1.2 2.8-4.7c1.3-2.3 4.1-3.2 6.6-2.1l5 2.1 5-2.2c2.4-1 5.2-.1 6.6 2.1l2.8 4.7 5.4 1.2c2.6.6 4.3 3 4 5.6l-.5 5.4 3.6 4.1c1.7 2 1.7 5-.1 6.9l-3.6 4.1.5 5.4c.3 2.6-1.5 5-4 5.6l-5.3 1.2-2.8 4.7c-1.3 2.3-4.1 3.2-6.6 2.1l-5-2.1-5 2.2c-.7.2-1.4.4-2.1.4zm13.7-5.6c0 .1 0 .1 0 0zm.7-.2zm-25.4-8.2 7.3 1.7 3.8 6.4 6.9-3 6.9 2.9 3.8-6.5 7.3-1.7-.7-7.5 4.9-5.6-4.8-5.5.7-7.5-7.3-1.7-3.8-6.5-6.9 3-6.9-2.9-3.9 6.4-7.3 1.6.7 7.4-4.9 5.7 4.9 5.6-.7 7.7zm0 .4zm36.2 0zm.3-.6zm-.3-26.5zm-36.2 0zm10.8-7.8zm.6-.2z"/><path class="highlighted" d="M66.4 58.5c0 1.1-.3 3-1.6 6.7l-.9 2.5H62l-1-2.6c-1.4-3.7-1.6-5.5-1.6-6.7 0-2.2 1.4-3.4 3.5-3.4 2.1.1 3.5 1.3 3.5 3.5zm-6.8 14.7c0-1.8 1.4-3.3 3.3-3.3s3.3 1.4 3.3 3.3-1.4 3.2-3.3 3.2-3.3-1.4-3.3-3.2z"/></svg>';
}

function copylink_svg(element) {
  //document.getElementById(element).innerHTML = '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"><defs><linearGradient id="linear-gradient" x1="281.08" y1="352.73" x2="643.12" y2="-9.32" gradientTransform="translate(-192.17 461.34) rotate(-45)" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#231f20"/><stop offset="1" stop-color="#58595b"/></linearGradient></defs><path d="M80.63,388.59l42.77,42.77a35.24,35.24,0,0,0,49.78,0l80-80,0,.05a.63.63,0,0,0,.14-.18l8.2-8.2a28.25,28.25,0,0,1,39.81,0l9.91,9.93a28.22,28.22,0,0,1,0,39.81l-8.18,8.2a1.09,1.09,0,0,1-.18.12l0,0-80,79.94a105.67,105.67,0,0,1-149.3,0L30.86,438.37a105.73,105.73,0,0,1,0-149.31l80-80v0A1.07,1.07,0,0,0,111,209l8.2-8.2a28.22,28.22,0,0,1,39.81,0l9.91,9.91a28.19,28.19,0,0,1,0,39.81l-8.19,8.2a1.47,1.47,0,0,1-.18.14l.05.05-80,79.94A35.24,35.24,0,0,0,80.63,388.59Zm350.73-215.4-80,80,.05.05a.71.71,0,0,0-.18.14l-8.18,8.18a28.22,28.22,0,0,0,0,39.81l9.91,9.93a28.25,28.25,0,0,0,39.81,0l8.2-8.18a.36.36,0,0,1,.14-.18h0l80-79.94a105.73,105.73,0,0,0,0-149.31L438.35,30.88a105.67,105.67,0,0,0-149.29,0l-80,80,0,0c-.05.05-.12.09-.18.14l-8.19,8.19a28.24,28.24,0,0,0,0,39.83l9.91,9.91a28.24,28.24,0,0,0,39.83,0l8.19-8.18a.43.43,0,0,1,.14-.18l0,0,80-79.94a35.24,35.24,0,0,1,49.78,0l42.77,42.75A35.24,35.24,0,0,1,431.36,173.19Zm-91.51-16a28.22,28.22,0,0,0-39.81,0l-140,140A28.23,28.23,0,0,0,160,337l15,15a28.25,28.25,0,0,0,39.81,0l140-140a28.22,28.22,0,0,0,0-39.81Z" fill="url(#linear-gradient)"/></svg>';
}
