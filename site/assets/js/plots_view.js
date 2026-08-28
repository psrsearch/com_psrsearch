/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2021-2022 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */


function clear_page() {

    elements = [ 
        'telescope','centralfreq','dec','odate','mjd',
        'period', 'dm', 'pdot', 'chi2', 'sigma', 'score',
        'gdm','pss', 'plotid' 
    ]

    elements.forEach(function(element_id) {
        if (element = document.getElementById(element_id)) {
            element.innerHTML = '';
        }
    })
}

function ntake(data, f)
{
    var ndata = [];
    len = data.length;
    i = 0;

    while(i < len)
    {
        ndata.push( data[ Math.floor(i)] );

        i = i + f;
    }

    return ndata;
}

function update_page(data) {

    expert_mode = false;
    
    ele = document.getElementById('switch');

    if (ele && ele.checked)
        expert_mode = true;

    clear_page();

    Mousetrap.bind('s', function() { document.getElementById("previous").click() });
    Mousetrap.bind('a', function() { document.getElementById("previous").click() });
    Mousetrap.bind('d', function() { document.getElementById("next").click() });

    if (data == null) {
        return;
    }

	psr_meta('meta', data['meta'], data['id'])

    if (!('spp' in data)) {
    	psr_profile_plot('#chart1', data['profile'])
    	psr_tvp_plot('#chart2', data['TvP'], data['meta']['observation_length'], 2.0)
    	psr_fvp_plot('#chart3', data['meta']['lowfreq'], data['meta']['highfreq'], data['FvP'])
    	psr_dmcurve_plot('#chart4', data['meta']['lowdm'], data['meta']['highdm'], data['DMc'])
    }
    else
    {
        psr_snr_histo('#chart1', data['spp'])
        psr_dm_histo('#chart2', data['spp'])
        //psr_sigma_vs_dm('#chart3', data['spp'])
        //psr_dm_vs_time('#chart4', data['spp'])       
        psr_sigma_vs_dm('#chart3', data['spp'])
        psr_dm_vs_time('#chart4', data['spp'])
    }

    /* 'grade' element controls whether we display grading controls on this page */
	if (document.getElementById('grade') == undefined) return;

	document.getElementById('plot_id').value = data['id'];

    /* The svg icons are inlined to their respective locations here */
    /* Its possible that having them be seperate assets may be faster */
    /* when caching is taken into account. This can be considered */
    /* in a future iteration of this code */

	psr_rfi_svg('yg-rfi-button')
	psr_noise_svg('yg-noise-button')
	psr_isapulsar_svg('yg-isknown-button')
	psr_maybeapulsar_svg('yg-maybe-button')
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

    if (expert_mode) {
        document.getElementById('grade1').style.visibility = 'hidden';
        document.getElementById('grade2').style.visibility = 'hidden';
        document.getElementById('grade3').style.visibility = 'hidden';
        document.getElementById('grade4').style.visibility = 'hidden';
    }

    /* add onclick events */

    document.getElementById('r-notapulsar1').addEventListener('click', onclick_grade);
    document.getElementById('r-maybeapulsar1').addEventListener('click', onclick_grade);
    document.getElementById('r-isapulsar1').addEventListener('click', onclick_grade);
    document.getElementById('r-notapulsar2').addEventListener('click', onclick_grade);
    document.getElementById('r-maybeapulsar2').addEventListener('click', onclick_grade);
    document.getElementById('r-isapulsar2').addEventListener('click', onclick_grade);
    document.getElementById('r-notapulsar3').addEventListener('click', onclick_grade);
    document.getElementById('r-maybeapulsar3').addEventListener('click', onclick_grade);
    document.getElementById('r-isapulsar3').addEventListener('click', onclick_grade);
    document.getElementById('r-notapulsar4').addEventListener('click', onclick_grade);
    document.getElementById('r-maybeapulsar4').addEventListener('click', onclick_grade);
    document.getElementById('r-isapulsar4').addEventListener('click', onclick_grade);
    document.getElementById('r-noise').addEventListener('click', onclick_grade);
    document.getElementById('r-rfi').addEventListener('click', onclick_grade);
    document.getElementById('r-maybe').addEventListener('click', onclick_grade);
    document.getElementById('r-knownpulsar').addEventListener('click', onclick_grade);
    document.getElementById('r-newpulsar').addEventListener('click', onclick_grade);


    skip = document.getElementById('skip');
    
    if (skip)
    {
            skip.onclick= function() { skip_plot(data['id']); };
    }

    plot_type = document.getElementById('plot-type');
    if (plot_type)
    {
        plot_type.onclick = function() { focus_grade('plotType'); };
    }

    /* add focus events */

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
    document.getElementById('r-noise').addEventListener('focus', onfocus_grade);
    document.getElementById('r-rfi').addEventListener('focus', onfocus_grade);
    document.getElementById('r-maybe').addEventListener('focus', onfocus_grade);
    document.getElementById('r-knownpulsar').addEventListener('focus', onfocus_grade);
    document.getElementById('r-newpulsar').addEventListener('focus', onfocus_grade);
    document.getElementById('known').addEventListener('focus', onfocus_grade);
    document.getElementById('comment').addEventListener('focus', onfocus_grade);
    document.getElementById('grade').addEventListener('focus', onfocus_grade);
    document.getElementById('ungrade').addEventListener('focus', onfocus_grade);
    if (skip)
        {skip.addEventListener('focus', onfocus_grade);
        }

    previous = document.getElementById('previous');
    if (previous)
        {
            previous.addEventListener('focus', onfocus_grade);
        }

    /* add blur events */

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
    document.getElementById('r-noise').addEventListener('blur', onblur_grade);
    document.getElementById('r-rfi').addEventListener('blur', onblur_grade);
    document.getElementById('r-maybe').addEventListener('blur', onblur_grade);
    document.getElementById('r-knownpulsar').addEventListener('blur', onblur_grade);
    document.getElementById('r-newpulsar').addEventListener('blur', onblur_grade);
    document.getElementById('known').addEventListener('blur', onblur_grade);
    document.getElementById('comment').addEventListener('blur', onblur_grade);
    document.getElementById('grade').addEventListener('blur', onblur_grade);
    document.getElementById('ungrade').addEventListener('blur', onblur_grade);
    if (skip) { skip.addEventListener('blur', onblur_grade); }
    if (previous) { previous.addEventListener('blur', onblur_grade); }

    /* add input events */

    document.getElementById('known').addEventListener('input', update_form_elements);
    
    /* add keyboard bindings */

    if (!('spp' in data)) {
        Mousetrap.bind('1', function() { focus_grade('plot1');});
	    Mousetrap.bind('2', function() { focus_grade('plot2');});
	    Mousetrap.bind('3', function() { focus_grade('plot3');});
	    Mousetrap.bind('4', function() { focus_grade('plot4');});
    } else {
        Mousetrap.bind('1', function() { focus_grade('plot1');});
	    Mousetrap.bind('2', function() { focus_grade('plot2');});
	    Mousetrap.bind('3', function() { focus_grade('plot3');});
	    Mousetrap.bind('4', function() { focus_grade('plot4');});
    }

	Mousetrap.bind('5', function() { focus_grade('plotType');});
	Mousetrap.bind('6', function() { document.getElementById('known').focus(); return false;});
	Mousetrap.bind('7', function() { document.getElementById('comment').focus(); return false;});

    Mousetrap.bind('z', function() { set_grade('noise')})
    Mousetrap.bind('r', function() { set_grade('rfi') })
    Mousetrap.bind('w', function() { set_grade('newpulsar') })
    Mousetrap.bind('k', function() { set_grade('known');})
    Mousetrap.bind('n', function() { set_grade('not');})
    Mousetrap.bind('m', function() { set_grade('maybe');})
    Mousetrap.bind('p', function() { set_grade('is');})
	Mousetrap.bind('enter', function() { document.getElementById("grade").click(); return false; });
	Mousetrap.bind('f', function() { document.getElementById("grade").click(); return false; });
    Mousetrap.bind('x', function() { document.getElementById("ungrade").click() });
    

    update_form_elements();

    /* focus starts on profile plot */

    if (!('spp' in data)) {
        focus_grade('plot1');
    } else {
        focus_grade('plot1')
    }
}

/* z,r,w,k,n,m,p */

function set_grade(grade) {

    if (grade == 'known') {        
        document.getElementById('r-knownpulsar').click()
        // if done synchronously it will fail when first making box visible
        setTimeout("document.getElementById('known').focus()",100);
        return;
    }

    if (grade == 'noise') {
        document.getElementById('r-noise').click()
        document.getElementById('grade').focus()
        return;
    }

    if (grade == 'rfi') {
        document.getElementById('r-rfi').click()
        document.getElementById('grade').focus();
        return;
    }


    if (grade == 'newpulsar') {
        document.getElementById('r-newpulsar').click()
        document.getElementById('grade').focus();
        return;
    }

    profile = document.getElementById('plot1-plot');

    if (profile && profile.contains(document.activeElement)) {

        r = document.getElementById('r-' + grade + 'apulsar1')
        
        if (r.checked) {
            r.click();
        } else {
            r.click();
            focus_grade('plot2');
        }

        return;
    }

    snr_histo = document.getElementById('plot1-plot');

    if (snr_histo && snr_histo.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar1').click()
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar1').click()
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar1').click()
        }

        focus_grade('plot2');
        
        return;
    }

    plot2 = document.getElementById('plot2-plot');

    if (plot2 && plot2.contains(document.activeElement)) {

        r = document.getElementById('r-' + grade + 'apulsar2')
        
        if (r.checked) {
            r.click();
        } else {
            r.click();
            focus_grade('plot3');
        }

        return;
    }

    dm_histo = document.getElementById('plot2-plot');

    if (dm_histo && dm_histo.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar2').click()
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar2').click()
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar2').click()
        }

        focus_grade('plot3');     

        return;
    }

    plot3 = document.getElementById('plot3-plot');

    if (plot3 && plot3.contains(document.activeElement)) {

        r = document.getElementById('r-' + grade + 'apulsar3')
        
        if (r.checked) {
            r.click();
        } else {
            r.click();
            focus_grade('plot4');
        }

        return;
    }
    
    snr_dm = document.getElementById('plot3-plot');

    if (snr_dm && snr_dm.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar3').click()
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar3').click()
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar3').click()
        }

        focus_grade('plot4');     

        return;
    }

    plot4 = document.getElementById('plot4-plot');

    if (plot4 && plot4.contains(document.activeElement)) {

        r = document.getElementById('r-' + grade + 'apulsar4')
        
        if (r.checked) {
            r.click();
        } else {
            r.click();
            focus_grade('plotType');
        }

        return;
    }

    dm_time = document.getElementById('plot4-plot');

    if (dm_time && dm_time.contains(document.activeElement)) {

        if (grade == 'not') {
            document.getElementById('r-notapulsar4').click()
        } else if (grade == 'maybe') {
            document.getElementById('r-maybeapulsar4').click()
        } else if ( grade == 'is') {
            document.getElementById('r-isapulsar4').click()
        }

        focus_grade('plotType');

        return;
    }

    if (grade == 'maybe') {
        document.getElementById('r-maybe').click()
        document.getElementById('grade').focus();
        return;
    }

}


function update_plottype(name) {
    console.log('update_plottype');
    eles =  document.getElementsByName(name);

    for (var i =0; i < eles.length; i++) {
        p = eles[i].parentElement;

        if (eles[i].checked) {
            //p.setAttribute('class','grade-option grade-selected');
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


function onclick_grade(event)
{
    eles =  document.getElementsByName(event.target.name);

    for (var i =0; i < eles.length; i++) {
        
        p = eles[i].parentElement;

        if (eles[i].id == event.target.id) {
            if (eles[i].checked) {
               p.setAttribute('class','grade-option grade-selected');
            } else {
               p.setAttribute('class','grade-option');
            }
        } else {
            if (eles[i].checked) {
                eles[i].checked = false;
                p.setAttribute('class','grade-option');
            }
        }

    }

    update_form_elements();
}

/* focus events */

function onfocus_grade(event) {

    /* 
        When a grading element gets focus we either change the background color
        of a child element or change the color of the border around the element itself
    */
    var bgelement;
    var belement;

    if (this.name == "plot1") {
        bgelement = document.querySelector('#plot1-plot div.grades')
    }
    else if (this.name == "plot2") {
        bgelement = document.querySelector('#plot2-plot div.grades')
    }
    else if (this.name == "plot3") {
        bgelement = document.querySelector('#plot3-plot div.grades')
    }
    else if (this.name == "plot4") {
        bgelement = document.querySelector('#plot4-plot div.grades')
    }
    else if (this.name == "plot1") {
        bgelement = document.querySelector('#plot1-plot div.grades')
    }
    else if (this.name == "plot2") {
        bgelement = document.querySelector('#plot2-plot div.grades')
    }
    else if (this.name == "plot3") {
        bgelement = document.querySelector('#plot3-plot div.grades')
    }
    else if (this.name == "plot4") {
        bgelement = document.querySelector('#plot4-plot div.grades')
    }
    else if (this.name == "plotType") {
        bgelement = document.querySelector('#your-grade div.grades')
    }
    else if (this.name == "comment") {
        bgelement = document.getElementById('comments');
    }
    else if (this.name == "known") {
        bgelement = document.getElementById('knownpulsar');
    }
    else if (this.name == "grade") {
        belement = document.getElementById('grade');
    }
    else if (this.name == "skip") {
        belement = document.getElementById('skip');
    }
    else if (this.name == "ungrade") {
        belement = document.getElementById('ungrade');
    }
    else if (this.name == "previous") {
        belement = document.getElementById('previous');
    }


    if (bgelement) {
        bgelement.style.backgroundColor = "#DBEDFF";
    }

    if (belement) {
        belement.style.borderColor = "black";
    }
}

/* blur events */

function onblur_grade(event) {

    /* 
        When a grading element looses focus we either change the background color
        of a child element or change the color of the border around the element itself
    */

    var bgelement;
    var belement;

    if (this.name == "plot1") {
        bgelement = document.querySelector('#plot1-plot div.grades')
    }
    else if (this.name == "plot2") {
        bgelement = document.querySelector('#plot2-plot div.grades')
    }
    else if (this.name == "plot3") {
        bgelement = document.querySelector('#plot3-plot div.grades')
    }
    else if (this.name == "plot4") {
        bgelement = document.querySelector('#plot4-plot div.grades')
    }
    else if (this.name == "plot1") {
        bgelement = document.querySelector('#plot1-plot div.grades')
    }
    else if (this.name == "plot2") {
        bgelement = document.querySelector('#plot2-plot div.grades')
    }
    else if (this.name == "plot3") {
        bgelement = document.querySelector('#plot3-plot div.grades')
    }
    else if (this.name == "plot4") {
        bgelement = document.querySelector('#plot4-plot div.grades')
    }
    else if (this.name == "plotType") {
        bgelement = document.querySelector('#your-grade div.grades')
    }
    else if (this.name == "comment") {
        bgelement = document.getElementById('comments');
    }
    else if (this.name == "known") {
        bgelement = document.getElementById('knownpulsar');
    }
    else if (this.name == "grade") {
        belement = document.getElementById('grade');
    }
    else if (this.name == "skip") {
        belement = document.getElementById('skip');
    }
    else if (this.name == "ungrade") {
        belement = document.getElementById('ungrade');
    }
    else if (this.name == "previous") {
        belement = document.getElementById('previous');
    }

    if (bgelement) {
        bgelement.style.backgroundColor = "white";
    }

    if (belement) {
        belement.style.borderColor = "white";
    }
}

function focus_grade(name) {

    focus = false;
    eles =  document.getElementsByName(name);

    if (eles.length == 0) {
        return
    }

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


/*
    Hide/Show form elements based on current state of form
*/

function update_form_elements()
{
    var switchEl = document.getElementById('switch');
    var expert_mode = switchEl ? switchEl.checked : false;
    var grade = document.getElementById('grade');
    var known = document.getElementById("known");
    var plot_type = document.getElementById("plot_type");
    var plot1 = document.querySelector('input[name="plot1"]:checked');
    var plot2 = document.querySelector('input[name="plot2"]:checked');
    var plot3 = document.querySelector('input[name="plot3"]:checked');
    var plot4 = document.querySelector('input[name="plot4"]:checked');  
    var plotType = document.querySelector('input[name="plotType"]:checked');
    var chart1 = document.querySelector('#chart1 svg');
    var has_data = chart1.getAttribute('data-width') != 0;

	if (expert_mode || !has_data)
	    visibility = 'hidden';
	else
	    visibility = 'visible';
    
	document.getElementById('grade1').style.visibility = visibility;
    document.getElementById('grade2').style.visibility = visibility;
    document.getElementById('grade3').style.visibility = visibility;
    document.getElementById('grade4').style.visibility = visibility;

    if (!has_data  || !expert_mode && (!plot1 || !plot2 || !plot3 || !plot4)) {
        grade.disabled = 1;
    }
    else if (plotType && ((plotType.value == 1) || (plotType.value == 2) || (plotType.value == 3) || (plotType.value == 5))) {
        grade.disabled= 0;
    }
    else if (plotType && ((plotType.value == 4)) && (known.value.length > 0)) {
        grade.disabled = 0;
    } else {
        grade.disabled = 1;
    }

    if (has_data && plotType && (plotType.value == 4)) {
        document.getElementById('knownpulsar').style.visibility = 'visible';
    } else {
        document.getElementById('knownpulsar').style.visibility = 'hidden';
        document.getElementById('known').value = '';
   }

   if (!has_data)
   {
	document.getElementById('grade1').style.visibility = 'hidden';
    document.getElementById('grade2').style.visibility = 'hidden';
    document.getElementById('grade3').style.visibility = 'hidden';
    document.getElementById('grade4').style.visibility = 'hidden';
    document.getElementById('plot-type').style.visibility = 'hidden';
    document.getElementById('comments').style.visibility = 'hidden';
    document.getElementById('knownpulsar').style.visibility = 'hidden';
    document.getElementById('grade').disabled = true;
    document.getElementById('ungrade').disabled = true;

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

function COPYSIGN(a,b) {
    return ((b) < 0.0 ? (-Math.abs(a)) : (Math.abs(a)))
}

function nice_output_2(val, err) {
    /* Generates a string in "output" of length len with "val" rounded  */
    /*   to the appropriate decimal place and the error in parenthesis  */
    /*   as in scientific journals.  The error has 2 decimal places.    */
    /* Note:  len should be ~ 20 to show full double precision          */
    /*   if the base 10 exponent of the error needs to be shown.        */
    /*   If len == 0, left-justified minimum length string is returned. */
    /*   If len > 0, the string returned has is right justified.        */

    var errexp, errval, outexp, valexp, tmp;
    var rndval, outmant;
    var temp;

    if (Math.abs(err) == 0.0) {
        errexp = 0;
    } else {
        errexp = Math.floor(Math.log10(Math.abs(err)));
    }

    /* 2 digit error value: */

    errval = Math.floor( Math.abs(err) * Math.pow(10.0, (-errexp + 1)) + 1e-14 + 0.5);
    if (errval == 100) {
        errval = 10;
        errexp++;
    }

    /* val rounded to the appropriate decimal place due to err: */

    rndval = Math.pow(10.0, (errexp - 1)) * Math.floor(val * Math.pow(10.0, (-errexp + 1)) + 0.5);

    /* Base 10 exponent of output value: */

    if (rndval == 0.0) {
        outexp = 0;
    } else {
        outexp = Math.floor(Math.log10(Math.abs(rndval)));
    }

    /* Base 10 exponent of original value: */

    if (val == 0.0) {
        valexp = 0;
    } else {
        valexp = Math.floor(Math.log10(Math.abs(val)));
    }

    /* Signed base 10 mantissa of output value: */

    outmant = rndval * Math.pow(10.0,  (-outexp));

    if (outexp < -4) {
        tmp = outexp - errexp + 1;

        if (tmp < 2) {
            if (tmp == 0) {
                //sprintf(temp, "% .1f(%d.%d)x10^%d", outmant / 10, errval / 10, errval % 10, outexp + 1);
                temp = ((outmant<0) ? '' : ' ') + (outmant / 10).toFixed(1) + '(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')x10<sup>' + (outexp + 1) + '</sup>'
            } else {
                //sprintf(temp, "% .1f(%d.%d)x10^%d", outmant, errval / 10, errval % 10, outexp);
                temp = ((outmant<0) ? '' : ' ') + (outmant).toFixed(1) + '(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')x10<sup>' + (outexp) + '</sup>'
            }
        } else {
            // sprintf(temp, "% .*f(%.2d)x10^%d", tmp, outmant, errval, outexp);
            temp = ((outmant<0) ? '' : ' ') + (outmant).toFixed(tmp) + '(' + errval.toPrecision(2) + ')x10<sup>' + (outexp) + '</sup>'
        }
    }
    else if (errexp - valexp > 1 && (errexp != 0 && errexp != 1)) {
        // sprintf(temp, "0.0(%d.%d)x10^%d", errval / 10, errval % 10, errexp);
        temp = '0.0(' + Math.floor(errval/10) + '.' + (errval%10) + ')x10<sup>' + errexp + '</sup>';
    } else if (errexp == 0) {
        if (Math.abs(rndval) < 0.1) {
            rndval = Math.abs(rndval);
        }
        //sprintf(temp, "% .1f(%d.%d)", rndval, errval / 10, errval % 10);
        temp = ((rndval<0) ? '' : ' ') + rndval.toFixed(1) + '(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')';
    } else if (errexp < 0) {
        if (Math.abs(rndval) * Math.pow(10.0, (-errexp + 1)) < 0.1) {
            rndval = Math.abs(rndval);
        }        
        if (Math.abs(rndval) <= 1e-14 && errexp < -4) {
            //sprintf(temp, "0.0(%d.%d)x10^%d", errval / 10, errval % 10, errexp);
            temp = '0.0(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')x10<sup>' + errexp + '</sup>'
        } else {
            //sprintf(temp, "% .*f(%.2d)", -errexp + 1, rndval, errval);
            temp = ((rndval<0) ? '' : ' ') + rndval.toFixed(-errexp + 1) + '(' + errval.toPrecision(2) + ')'
        }
    } else if (errexp - outexp == 0) {

        if (errexp == 1) {
            // sprintf(temp, "% d(%.2d)", (int) rndval, errval);
            temp = ((rndval<0) ? '' : ' ') + rndval + '(' + errval.toPrecision(2) + ')'
        } else {
            // sprintf(temp, "% .1f(%d.%d)x10^%d", outmant, errval / 10, errval % 10, errexp);
            temp = ((outmant<0) ? '' : ' ') + outmant.toFixed(1) + '(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')x10<sup>' + errexp + '</sup>'
        }
    } else if (errexp - outexp == 1) {

        if (Math.abs(outmant) < 0.99999999999999) {
            outmant = Math.abs(outmant);
        }
        // sprintf(temp, "% .1f(%d.%d)x10^%d", outmant / 10.0, errval / 10, errval % 10, errexp);
        temp = ((outmant<0) ? '' : ' ') + (outmant / 10.0).toFixed(1) + '(' + Math.floor(errval / 10) + '.' + (errval % 10) + ')x10<sup>' + errexp + '</sup>'
    } else if ((errexp > 1 && outexp > 1) && errexp - outexp <= -1) {
        // sprintf(temp, "% .*f(%.2d)x10^%d", outexp - errexp + 1, outmant, errval, outexp);
        temp = ((outmant<0) ? '' : ' ') + outmant.toFixed(outexp - errexp + 1) + '(' + errval.toPrecision(2) + ')x10<sup>' + outexp + '</sup>'
    } else if (errexp == 1 && outexp > 0) {
        // sprintf(temp, "% d(%.2d)", (int) rndval, errval);
        temp = ((rndval<0) ? '' : ' ') + rndval + '(' + errval.toPrecision(2) + ')'
    } else {
        temp = "This is an undefined condition in nice_output2()"
    }

    return temp
}

function psr_meta(element, meta, id) {

    // Only compute the date when MJD is present, and guard every DOM write:
    // some elements (telescope, odate, mjd, ...) don't exist on the
    // single-pulse layout, and an unguarded getElementById(...).innerHTML on a
    // missing element threw and aborted the rest of this setup.
    var haveMjd = ('MJD' in meta);
    if (haveMjd) {
        [year, month, day, hour, minute, secondsf] = mjd_to_datetime(meta['MJD']);
    }
    if ('survey' in meta) {
        if (e = document.getElementById('survey')) { e.innerHTML = meta['survey']; }
    }

    if ('telescope' in meta) {
        if (e = document.getElementById('telescope')) { e.innerHTML = meta['telescope']; }
    }

    if ('ra_hms' in meta) {
        arr = meta['ra_hms'].split(':');
        ra_h = $.trim(arr[0]) + ":";
        ra_m = $.trim(arr[1]) + ":";
        ra_s =  parseFloat($.trim(arr[2])) ;
        if (e = document.getElementById('ra')) { e.innerHTML = ra_h + ra_m + padLeadingZeros(ra_s,2); }
    }

    if ('dec_dms' in meta) {
        arr = meta['dec_dms'].split(':');
        dec_d = $.trim(arr[0]) + ":";
        dec_m = $.trim(arr[1]) + ":";
        dec_s = parseFloat($.trim(arr[2]));
        if (e = document.getElementById('dec')) { e.innerHTML = dec_d + dec_m + padLeadingZeros(dec_s,2); }
    }

    if ('sigma' in meta) {
      pnoise = meta['pnoise']
      sigma = meta['sigma'];
      if (e = document.getElementById('sigma')) { e.innerHTML = '< &nbsp;' + pnoise + " &nbsp;&nbsp;(" + sigma + "&sigma;)"; }
    }

    if (haveMjd && (e = document.getElementById('odate'))) {
        e.innerHTML = year + "-" + padLeadingZeros(month, 2) + "-" + padLeadingZeros(day, 2);
    }

    if (haveMjd && (e = document.getElementById('mjd'))) {
        e.innerHTML = meta['MJD'].toPrecision(11);
    }

    if ('period' in meta) {
        [Pcoefficient,Pexponent] = meta['period'].toExponential(20).split('e').map(Number);

        if ('perioderr' in meta) {
            console.log(meta['perioderr']);
            [PEcoefficient,PEexponent] = parseFloat(meta['perioderr']).toExponential(20).split('e').map(Number);
            perr = Math.round(PEcoefficient*10.0)
            document.getElementById('period').innerHTML = nice_output_2(meta['period']*1000,meta['perioderr']) + ' ms';
        }
        else
        {
            document.getElementById('period').innerHTML = meta['period']*1000 + ' ms';
        }
    }

    if ('pdot' in meta) {
        nice_output_2(meta['pdot'], meta['pdoterr'])
        pdot = meta['pdot'] ;//* 1000;
        [Pcoefficient,Pexponent] = pdot.toExponential(20).split('e').map(Number);

        if ('pdoterr' in meta) {
            [PEcoefficient,PEexponent] = parseFloat(meta['pdoterr']).toExponential(20).split('e').map(Number);

            if (PEexponent>=Pexponent) {
                perr = PEcoefficient.toPrecision(2)

            } else {
                perr = (PEcoefficient*10.0).toPrecision(2)
            }

            document.getElementById('pdot').innerHTML = nice_output_2(meta['pdot'],meta['pdoterr']) + ' s/s';
        }
        else
        {
            document.getElementById('pdot').innerHTML = meta['pdot'] + ' s/s';
        }

    }

    if ('input_file' in meta) {
        input_file = meta['input_file'];
        e = document.getElementById('input-file');

        if (e) {
            e.innerHTML = input_file;
        }
    }


    if ('bestdm' in meta) {
        document.getElementById('dm').innerHTML = meta['bestdm'].toFixed(3) + ' pc/cm<sup>3</sup>';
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
            tsample.innerHTML = meta['T_sample']*1000000 + " &micro;s"; // .toPrecision(4);
        }
    }

    if ('cfreq' in meta) {
        document.getElementById('cfreq').innerHTML = meta['cfreq'] + " MHz"; // .toPrecision(4);
    }

    if (e = document.getElementById('plotid')) { e.innerHTML = id; }

    if ('peace_score' in meta) {
        document.getElementById('score').innerHTML = meta['peace_score'].toPrecision(4);
    }

    if ('bestdm' in meta) {
        fetch_gdm(meta['ra_d'], meta['dec_d'], meta['bestdm'], 'ymw16');
    }
    else if ('dm_max' in meta && 'dm_min' in meta)
    {
        fetch_gdm(meta['ra_d'], meta['dec_d'], (meta['dm_max']-meta['dm_min'])/2.0, 'ymw16');
    }
    fetch_pss(meta['ra_d'], meta['dec_d'], "2.0", meta['bestdm'], '10.0');
}

function psr_noise_svg(element) {
    e = document.getElementById(element);

    if (e) {
        e.innerHTML = '<svg version="1.1" id="svg-rfi" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 40 40" xml:space="preserve"><style>.st0{fill:#4a505a}</style><circle id="Ellipse_1" class="st0" cx="8" cy="9" r="3"/><circle id="Ellipse_2" class="st0" cx="3" cy="19" r="3"/><circle id="Ellipse_3" class="st0" cx="16" cy="17" r="3"/><circle id="Ellipse_4" class="st0" cx="13" cy="27" r="3"/><circle id="Ellipse_5" class="st0" cx="24" cy="8" r="3"/><circle id="Ellipse_6" class="st0" cx="30" cy="15" r="3"/><circle id="Ellipse_7" class="st0" cx="24" cy="22" r="3"/><circle id="Ellipse_8" class="st0" cx="4" cy="31" r="3"/><circle id="Ellipse_9" class="st0" cx="24" cy="33" r="3"/><circle id="Ellipse_10" class="st0" cx="37" cy="26" r="3"/><circle id="Ellipse_11" class="st0" cx="13" cy="37" r="3"/><circle id="Ellipse_12" class="st0" cx="33" cy="3" r="3"/><circle id="Ellipse_13" class="st0" cx="16" cy="3" r="3"/><circle id="Ellipse_14" class="st0" cx="33" cy="37" r="3"/></svg>';
    }
}

function psr_rfi_svg(element) {
     e = document.getElementById(element);

    if (e) {e.innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 45 53" xml:space="preserve"><style>.st0{fill:none;stroke:#707071;stroke-width:2;stroke-linecap:round}</style><path id="Line_19" class="st0" d="M1 1v51"/><path id="Line_20" class="st0" d="M18 16v21"/><path id="Line_21" class="st0" d="M10 1v46"/><path id="Line_22" class="st0" d="M27 8v41"/><path id="Line_23" class="st0" d="M44 1v46"/><path id="Line_24" class="st0" d="M35 21v12"/></svg>'}
}

function psr_notapulsar_svg(element) {
    e = document.getElementById(element);

    if (e) {e.innerHTML = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 22 22" xml:space="preserve"><style>.st0{fill:none;stroke:#4a505a;stroke-width:2;stroke-linecap:round}</style><g id="Group_12" transform="translate(-615.086 -1010.086)"><path id="Line_15" class="st0" d="M616.1 1031.1l20-20"/><path id="Line_16" class="st0" d="M616.1 1011.1l20 20"/></g></svg>'}
}

function psr_maybeapulsar_svg(element) {
    e = document.getElementById(element);

    if (e) {e.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29.6 29.6"><path d="M29.6 28.8c-.1-.3-.2-.5-.4-.7L22 20.9c-.3-.3-.6-.5-.8-.7.4-.6.7-1 .9-1.5.1-.1.2-.2.3-.2.1-.4.2-.7.4-1.1l-.1.1c0-.1.1-.1.1-.2s0-.1.1-.2c0-.5.1-1 .1-1.5.2-2.4-.7-4.8-2.4-6.6-1.7-1.7-4.1-2.6-6.5-2.4-.9.3-1.8.5-2.7.7-.1.1-.3.2-.5.3l-1.5.9c0-.2-.1-.3-.2-.4L1.5.4 1.2.1C.9-.1.4 0 .1.3c0 .1-.1.2-.1.3 0 .4.1.7.4.9l4.8 4.8 3.2 3.2c-.4.5-.7.9-.9 1.4l-.3.3c-.2.5-.4 1-.5 1.5-.1.3-.1.6-.2.9v.7c0 .1 0 .1 0 0v.4c-.1 4.6 3.6 8.4 8.2 8.4h.8c.3-.1.5-.1.8-.1.2-.1.5-.2.8-.2.1-.1.3-.1.4-.2.1 0 .3 0 .4-.1.2-.1.3-.1.5-.2 0-.1 0-.1.1-.2.5-.3 1-.7 1.6-1 .1.1.2.1.2.2L28 29l.3.3c.2.2.6.2.8.1.3 0 .5-.3.5-.6zm-14.9-7.5c-3.6.1-6.6-2.8-6.6-6.4s2.8-6.6 6.4-6.6c3.6-.1 6.6 2.8 6.6 6.4v.1c0 3.6-2.9 6.5-6.4 6.5z" opacity="1.0" fill="#4a505a"/></svg>' }
}

function psr_isapulsar_svg(element) {
    e = document.getElementById(element);

    if (e) {e.innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 78.1 79" style="enable-background:new 0 0 78.1 79;" xml:space="preserve"> <g id="Group_97" transform="translate(49.706 50.682)"> <path id="Path_55" d="M18.6,20.7c-0.5,0-1-0.2-1.3-0.5l-17-17c-0.7-0.7-0.7-1.9,0-2.6s1.9-0.7,2.6,0l0,0l17,17 c0.7,0.7,0.7,1.9,0,2.6C19.6,20.5,19.1,20.7,18.6,20.7L18.6,20.7z"/> </g> <g id="Group_98" transform="translate(8.893 9.87)"> <path id="Path_56" d="M19,21c-0.5,0-1-0.2-1.3-0.5L0.3,3.2c-0.7-0.7-0.8-1.9,0-2.6s1.9-0.8,2.6,0c0,0,0,0,0,0l17.3,17.3 c0.7,0.7,0.7,1.9,0,2.6C19.9,20.8,19.5,21,19,21L19,21z"/> </g> <g id="Group_99" transform="translate(34.361 10.891)"> <path id="Path_57" d="M21.4,33c-1,0-1.9-0.8-1.8-1.9c0-0.8,0.5-1.5,1.2-1.7c6.9-2.4,10.5-10,8-16.9C26.4,5.6,18.8,2,12,4.5 C7.6,6,4.4,9.6,3.5,14.1c-0.2,1-1.2,1.6-2.2,1.4c-1-0.2-1.6-1.2-1.4-2.2c0,0,0,0,0,0c2-9.1,11-14.9,20.2-12.9 c9.1,2,14.9,11,12.9,20.2c-1.3,5.7-5.4,10.4-10.9,12.3C21.8,33,21.6,33,21.4,33z"/> </g> <g id="Group_100" transform="translate(31.45)"> <path id="Path_58" d="M23.2,46.9c-1,0-1.9-0.8-1.9-1.9c0-1,0.8-1.9,1.9-1.9c10.9,0,19.7-8.8,19.7-19.7c0-10.9-8.8-19.7-19.7-19.7 c-10.9,0-19.7,8.8-19.7,19.7c0,0.4,0,0.8,0,1.1c0.1,1-0.6,1.9-1.7,2s-1.9-0.6-2-1.7c0-0.1,0-0.1,0-0.2c0-0.4,0-0.9,0-1.3 C-0.2,10.5,10.3,0,23.2,0s23.5,10.5,23.5,23.5C46.7,36.4,36.2,46.9,23.2,46.9C23.2,46.9,23.2,46.9,23.2,46.9L23.2,46.9z"/> </g> <g id="Group_101" transform="translate(10.477 34.737)"> <path id="Path_59" d="M16.7,33.3c-9.4,0-16.9-7.6-16.9-16.9c0-7.6,5.1-14.3,12.5-16.3c1-0.3,2,0.3,2.3,1.3c0.3,1-0.3,2-1.3,2.3 C6.2,5.6,2,12.8,4,19.9s9.2,11.2,16.2,9.3c4-1.1,7.2-4,8.8-7.8c0.4-0.9,1.5-1.4,2.4-1c0.9,0.4,1.4,1.4,1,2.4 C29.9,29.2,23.6,33.4,16.7,33.3z"/> </g> <g id="Group_102" transform="translate(0 32.062)"> <path id="Path_60" d="M23.2,46.9C10.3,46.8-0.1,36.2,0,23.2C0.1,10.5,10.5,0.1,23.2,0c1,0,1.9,0.8,1.9,1.9c0,1-0.8,1.9-1.9,1.9 c-10.9,0-19.7,8.8-19.7,19.7s8.8,19.7,19.7,19.7S43,34.4,43,23.5c0,0,0,0,0,0c0-1,0.8-1.9,1.9-1.9c1,0,1.9,0.8,1.9,1.9 C46.7,36.4,36.2,46.9,23.2,46.9z"/> </g> <g id="Group_103" transform="translate(21.682 22.819)"> <path id="Path_61" d="M17.5,35.4c-9.8,0-17.7-7.9-17.7-17.7S7.7,0,17.5,0s17.7,7.9,17.7,17.7C35.2,27.5,27.3,35.4,17.5,35.4z M17.5,3.7c-7.7,0-14,6.3-14,14c0,7.7,6.3,14,14,14s14-6.3,14-14C31.5,10,25.2,3.7,17.5,3.7z"/> </g> </svg>' }
}

function psr_newpulsar_svg(element) {

    e = document.getElementById(element);

    if (e) {
        e.innerHTML = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 126.7 127.7" style="enable-background:new 0 0 126.7 127.7" xml:space="preserve"><path d="M108.6 113c-.7 0-1.5-.3-2-.8L80.4 86c-1.1-1.1-1.1-2.9 0-4s2.9-1.1 4 0l26.1 26.1c1.1 1.1 1.1 2.9 0 4-.5.6-1.2.9-1.9.9zM46.2 50.6c-.7 0-1.5-.3-2-.8L17.5 23.1c-1.1-1.1-1.1-2.9 0-4s2.9-1.1 4 0l26.7 26.7c1.1 1.1 1.1 2.9 0 4-.5.6-1.2.8-2 .8zM89.3 70.6c-1.2 0-2.3-.7-2.7-1.9-.5-1.5.3-3.1 1.7-3.6 8.1-2.9 13.6-10.6 13.6-19.2 0-11.2-9.1-20.4-20.4-20.4-9.5 0-17.9 6.7-19.9 16-.3 1.5-1.9 2.5-3.4 2.2-1.5-.3-2.5-1.9-2.2-3.4 2.6-11.9 13.3-20.5 25.5-20.5 14.4 0 26.1 11.7 26.1 26.1 0 11-7 20.9-17.4 24.6-.3.1-.6.1-.9.1z"/><path d="M87.6 75.3c-1.6 0-2.9-1.3-2.9-2.9s1.3-2.9 2.9-2.9c16.8 0 30.4-13.6 30.4-30.4S104.4 8.7 87.6 8.7 57.2 22.4 57.2 39.1v1.8c.1 1.6-1.1 2.9-2.7 3-1.6.1-2.9-1.1-3-2.7 0-.7-.1-1.4-.1-2.1C51.4 19.2 67.7 3 87.6 3c19.9 0 36.1 16.2 36.1 36.1 0 20-16.2 36.2-36.1 36.2zM45.2 107.9c-14.4 0-26.1-11.7-26.1-26.1 0-11.8 7.9-22.1 19.3-25.2 1.5-.4 3.1.5 3.5 2 .4 1.5-.5 3.1-2 3.5-8.9 2.4-15 10.5-15 19.7 0 11.2 9.1 20.4 20.4 20.4 8.4 0 15.8-5 18.9-12.8.6-1.5 2.3-2.2 3.7-1.6 1.5.6 2.2 2.3 1.6 3.7-4.1 10-13.6 16.4-24.3 16.4z"/><path d="M39.1 124.7C19.2 124.7 3 108.5 3 88.6c0-19.9 16.2-36.1 36.1-36.1 1.6 0 2.9 1.3 2.9 2.9s-1.3 2.9-2.9 2.9c-16.8 0-30.4 13.6-30.4 30.4S22.3 119 39.1 119s30.4-13.6 30.4-30.4c0-1.6 1.3-2.9 2.9-2.9s2.9 1.3 2.9 2.9c0 19.9-16.3 36.1-36.2 36.1z"/><path class="highlighted" d="M55.4 92.8c-1.8 0-3.5-.9-4.5-2.5l-2.8-4.7-5.4-1.2c-2.6-.6-4.3-3-4-5.6l.5-5.4-3.6-4.1c-1.7-2-1.7-4.9 0-6.9l3.6-4.1-.5-5.4c-.3-2.6 1.5-5 4.1-5.6l5.3-1.2 2.8-4.7c1.3-2.3 4.1-3.2 6.6-2.1l5 2.1 5-2.2c2.4-1 5.2-.1 6.6 2.1l2.8 4.7 5.4 1.2c2.6.6 4.3 3 4 5.6l-.5 5.4 3.6 4.1c1.7 2 1.7 5-.1 6.9l-3.6 4.1.5 5.4c.3 2.6-1.5 5-4 5.6l-5.3 1.2-2.8 4.7c-1.3 2.3-4.1 3.2-6.6 2.1l-5-2.1-5 2.2c-.7.2-1.4.4-2.1.4zm13.7-5.6c0 .1 0 .1 0 0zm.7-.2zm-25.4-8.2 7.3 1.7 3.8 6.4 6.9-3 6.9 2.9 3.8-6.5 7.3-1.7-.7-7.5 4.9-5.6-4.8-5.5.7-7.5-7.3-1.7-3.8-6.5-6.9 3-6.9-2.9-3.9 6.4-7.3 1.6.7 7.4-4.9 5.7 4.9 5.6-.7 7.7zm0 .4zm36.2 0zm.3-.6zm-.3-26.5zm-36.2 0zm10.8-7.8zm.6-.2z"/><path class="highlighted" d="M66.4 58.5c0 1.1-.3 3-1.6 6.7l-.9 2.5H62l-1-2.6c-1.4-3.7-1.6-5.5-1.6-6.7 0-2.2 1.4-3.4 3.5-3.4 2.1.1 3.5 1.3 3.5 3.5zm-6.8 14.7c0-1.8 1.4-3.3 3.3-3.3s3.3 1.4 3.3 3.3-1.4 3.2-3.3 3.2-3.3-1.4-3.3-3.2z"/></svg>';
    }
}

function copylink_svg(element) {
    e = document.getElementById(element);

    if (e) {
        e.innerHTML = '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"><defs><linearGradient id="linear-gradient" x1="281.08" y1="352.73" x2="643.12" y2="-9.32" gradientTransform="translate(-192.17 461.34) rotate(-45)" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#231f20"/><stop offset="1" stop-color="#58595b"/></linearGradient></defs><path d="M80.63,388.59l42.77,42.77a35.24,35.24,0,0,0,49.78,0l80-80,0,.05a.63.63,0,0,0,.14-.18l8.2-8.2a28.25,28.25,0,0,1,39.81,0l9.91,9.93a28.22,28.22,0,0,1,0,39.81l-8.18,8.2a1.09,1.09,0,0,1-.18.12l0,0-80,79.94a105.67,105.67,0,0,1-149.3,0L30.86,438.37a105.73,105.73,0,0,1,0-149.31l80-80v0A1.07,1.07,0,0,0,111,209l8.2-8.2a28.22,28.22,0,0,1,39.81,0l9.91,9.91a28.19,28.19,0,0,1,0,39.81l-8.19,8.2a1.47,1.47,0,0,1-.18.14l.05.05-80,79.94A35.24,35.24,0,0,0,80.63,388.59Zm350.73-215.4-80,80,.05.05a.71.71,0,0,0-.18.14l-8.18,8.18a28.22,28.22,0,0,0,0,39.81l9.91,9.93a28.25,28.25,0,0,0,39.81,0l8.2-8.18a.36.36,0,0,1,.14-.18h0l80-79.94a105.73,105.73,0,0,0,0-149.31L438.35,30.88a105.67,105.67,0,0,0-149.29,0l-80,80,0,0c-.05.05-.12.09-.18.14l-8.19,8.19a28.24,28.24,0,0,0,0,39.83l9.91,9.91a28.24,28.24,0,0,0,39.83,0l8.19-8.18a.43.43,0,0,1,.14-.18l0,0,80-79.94a35.24,35.24,0,0,1,49.78,0l42.77,42.75A35.24,35.24,0,0,1,431.36,173.19Zm-91.51-16a28.22,28.22,0,0,0-39.81,0l-140,140A28.23,28.23,0,0,0,160,337l15,15a28.25,28.25,0,0,0,39.81,0l140-140a28.22,28.22,0,0,0,0-39.81Z" fill="url(#linear-gradient)"/></svg>';
    }
}
