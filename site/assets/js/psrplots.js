/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */


function psr_profile_plot(element, width, height, rawdata)
{
    var aspect_ratio = 9.3/6.8;
    var chart = { width: width, height: height/aspect_ratio  }
    var margin = { top: (height-chart.height)+8, right: 0, bottom: 0, left: 20 };
    var data = { width: rawdata.length, height: 1, content: [] }

    data.content = rawdata.concat(rawdata);
    data.width = data.width * 2

    d3.selectAll("svg").remove()

    var x = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain(d3.range(0,data.width))

    var svg = d3.select(element)
      .append("svg")
        .attr("viewBox",`0 0 100 85`)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.50,1.0,1.5,2.0] )

    const xAxisGenerator = d3.axisBottom(x).scale(xScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);

    svg.append("g")
      .attr("transform", "translate(-0.5," + (chart.height-1) + ")")
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr("stroke-width","0.5")
      .call(xAxisGenerator);

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("x", chart.width/2)
      .attr("y", chart.height+17)
      .style('font-size', '.3em')
      .text("Phase");

    var y = d3.scaleLinear()
      .range([ chart.height-1, 0 ])
      .domain( d3.extent(rawdata) )

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])

    const yAxisGenerator = d3.axisLeft(y).scale(yScale).ticks(2).tickSizeOuter(0).tickSizeInner(3)

    svg.append('g')
      .attr('transform', 'translate(-.5,0)')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width','0.5')
      .call(yAxisGenerator)

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+16)
      .attr("x", -chart.height/2)
      .style('font-size', '.3em')
      .text("Intensity");

    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", '.5')
      .attr("d", d3.line()
        .x(function(d,i) { return x(i); })
        .y(function(d) { return y(d); })
        )
}

function psr_tvp_plot(element, width, height, rawdata)
{
    var aspect_ratio=9.5/20.8;
    var data = { width: rawdata[0].length, height: rawdata.length, content: [] }
    var chart = { width: width*aspect_ratio, height: height}
    var margin = { top: 7, right: 0, bottom: 0, left: (width-chart.width)+4 };
    var px = { width:chart.width / data.width, height: chart.height / data.height }

/*
  var chart = { width: width, height: height }
    var margin = { top: 2, right: 0, bottom: 0, left: 20 };
    var px = { width:4, height: 8 }
    var data = { width: rawdata.length, height: rawdata.length, content: [] }
*/
    for(y = 0; y < data.height; y++)
    {
        data.content.push.apply(data.content, rawdata[y])
        data.content.push.apply(data.content, rawdata[y])
    }

    data.width = data.width * 2

    px.width = chart.width / data.width;
    px.height = chart.height / data.height;

    // Build X scales and axis:
    var x = d3.scalePoint()
      .domain( d3.range(0,data.width) )
      .range([ 0, chart.width ])

      // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("viewBox",`0 0 100 85`)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")

    const xScale = d3.scalePoint()
      .range([ 0, chart.width ])
      .domain( [0,.50,1.0,1.5,2.0] )

    const xAxisGenerator = d3.axisBottom().scale(xScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);
    
    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height) + ')')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width','0.5')
      .call(xAxisGenerator)

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("x", chart.width/2)
      .attr("y", chart.height+15)
      .style('font-size', '.3rem')
      .text("Phase");

    // Build Y scales and axis:
    var y = d3.scalePoint()
      .range([ chart.height-px.height, 0])
      .domain( d3.range(data.height) )

    const yScale = d3.scaleLinear()
      .range([ 0, chart.height ])
      .domain( [data.height, 0] );

    const yAxisGenerator = d3.axisLeft().scale(yScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);

    svg.append('g')
      .attr('transform', 'translate(0,0)')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width','0.5')
      .call(yAxisGenerator)

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -chart.height/2)
      .style('font-size', '.3rem')
      .text("Time (s)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .domain(d3.extent(data.content))
      .range(["white","black"]);

    // Build plot
    svg.selectAll()
      .style("shape-rendering","crispedges")
      .data(data.content)
      .enter()
      .append("rect")
      .attr("x", function(d,i) { return x(i%data.width); })
      .attr("y", function(d,i) { return y(Math.floor(i/data.width)) })
      .attr("width", px.width)
      .attr("height", px.height)
      .style("fill", function(d) { return colormap(d)} )
   
}

function psr_fvp_plot(element, width, height, lowfreq, highfreq, rawdata)
{
    var data = { width: rawdata[0].length, height: rawdata.length, content: [] }
    var aspect_ratio = 10.0/13.4;//data.width * 2 / data.height;
    var chart = { width: width*aspect_ratio, height: height }
    var margin = { top: 7, right: 0, bottom: 0, left: (width-chart.width)+12 };
    var px = { width:chart.width / data.width, height: chart.height / data.height }
    var freq = { min: lowfreq, max: highfreq }

    console.log('fvp');
    console.log(width);
    console.log(chart.width);
    for(y = 0; y < rawdata.length; y++)
    {
          data.content.push.apply(data.content, rawdata[y])
          data.content.push.apply(data.content, rawdata[y])
    }

    data.width = data.width * 2;

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("viewBox",`0 0 100 85`)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")

    var x = d3.scalePoint()
        .range([ 0, chart.width-1 ])
        .domain( d3.range(0,data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,0.5,1,1.5,2.0] )

    const xAxisGenerator = d3.axisBottom().scale(xScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);
     
    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("x", chart.width/2)
      .attr("y", chart.height+15)
      .style('font-size', '.3em')
      .text("Phase");

    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height - 0) + ')')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width', 0.25)
      .call(xAxisGenerator)

    var y = d3.scalePoint()
      .range([ chart.height-1, 0 ])
      .domain( d3.range(data.height) )

    const yScale = d3.scaleLinear()
      .range([ 0, chart.height-1 ])
      .domain( [freq.max, freq.min] )

    const yAxisGenerator = d3.axisLeft().scale(yScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);

    svg.append('g')
      .attr('transform', 'translate(-1,0)')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width',0.25)
      .call(yAxisGenerator)

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+6)
      .attr("x", -height/2)
      .style('font-size', '.3rem')
      .text("Frequency (MHz)");

    var colormap  = d3.scaleLinear()
      .range(["white","black"])
      .domain(d3.extent(data.content))

    svg.selectAll()
      .data(data.content)
        .enter()
        .append("rect")
        .attr("x", function(d,i) { return x(i%data.width); })
        .attr("y", function(d,i) { return y(Math.floor(i/data.width)) })
        .attr("width", px.width)
        .attr("height", px.height)
        .style("fill", function(d) { return colormap(d)} )

      
  }

function psr_dmcurve_plot(element, width, height, rawdata, lowdm, highdm)
{
    var aspect_ratio = 10/4.6;
    var chart = { width: width, height: height/aspect_ratio }
    var margin = { top: (height-chart.height)+8, right: 0, bottom: 0, left: 20 };
    var data = { width: rawdata.length, height: 1, content: [] }

    data.content = rawdata

    var x = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain(d3.range(0,data.width))

    var svg = d3.select(element)
      .append("svg")
        .attr("viewBox",`0 0 100 85`)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    const xScale = d3.scaleLinear()
      .range([ 0, chart.width-1 ])
      .domain( [lowdm,highdm] )

    const xAxisGenerator = d3.axisBottom(x).scale(xScale).ticks(4).tickSizeOuter(0).tickSizeInner(3);

    svg.append("g")
      .attr("transform", "translate(-0.5," + (chart.height-1) + ")")
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width','0.5')
      .call(xAxisGenerator)

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("x", chart.width/2)
      .attr("y", chart.height+14)
      .style('font-size', '.3em')
      .text("DM (pc/cm³)");

    var y = d3.scaleLinear()
      .range([ chart.height-1, 0 ])
      .domain( d3.extent(rawdata) )

    const yScale = d3.scaleLinear()
     .range([ chart.height-1, 0 ])
     .domain( d3.extent(rawdata) )

    const yAxisGenerator = d3.axisLeft(y).scale(yScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);

    svg.append("g")
      .attr('transform', 'translate(-.5,0)')
      .style('font-family', 'inherit')
      .style('font-size', '.25em')
      .attr('stroke-width','0.5')
      .call(yAxisGenerator);

    svg.append("text")
      .attr("text-anchor", "middle")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+4)
      .attr("x", -chart.height/2)
      .style('font-size', '.3em')
      .text("Reduced  χ²");

    // Build plot
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", 0.5)
      .attr("d", d3.line()
        .x(function(d,i) { return x(i); })
        .y(function(d) { return y(d); })
      )
}

function skip_plot(plotid) {
        var url = "/api/psrsearch/plots/" + plotid + "/skip";
        var xhr = new XMLHttpRequest();
	var data = '';

        xhr.open("GET", url);

        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {

                if (xhr.readyState === 4) {
			fetch_nextplot();
                }
        };

        xhr.send();
}

function fetch_nextplot() {

        var url = "/api/psrsearch/plots/next/data";
        var xhr = new XMLHttpRequest();
	var data = '';

	clear_page();

        xhr.open("GET", url);

        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {

                if (xhr.readyState === 4) {
                        data = JSON.parse(xhr.responseText);
			update_page(data);
                }
        };

        xhr.send();
}

function fetch_plotdata(plotid) {

        var url = "/api/psrsearch/plotdata/" + plotid;
        var xhr = new XMLHttpRequest();
	var data = '';

        xhr.open("GET", url);

        xhr.setRequestHeader("Accept", "application/json");
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {

                if (xhr.readyState === 4) {
                        data = JSON.parse(xhr.responseText);
			update_page(data);
                }
        };

        xhr.send();
}


function fetch_gdm(ra, dec, dm, dmmodel) {

	var url = "/api/psrsearch/gdm/compute?ra=" + ra + "&dec=" + dec + "&dm=" + dm + "&dmmodel=" + dmmodel;
	var xhr = new XMLHttpRequest();

   	document.getElementById('gdm').innerHTML = '';

	xhr.open("GET", url);

	xhr.setRequestHeader("Accept", "application/json");
	xhr.setRequestHeader("Content-Type", "application/json");

	xhr.onreadystatechange = function () {

		if (xhr.readyState === 4) {
			data = JSON.parse(xhr.responseText);
 			distance = data.computed_d.value;
			maxdm = data.max_dm.value.toFixed(0);
			gdm = "max DM = " + maxdm + " pc/cm<sup>3</sup>";
    			document.getElementById('gdm').innerHTML = gdm;
   		}
	};

	xhr.send();
}

function fetch_pss(ra, dec, radius, dm, dmtol) {

	var url = "/api/psrsearch/pss/search?ra=" + ra + "&dec=" + dec + "&radius=" + radius + "&dm=" + dm + "&dmtol=" + dmtol;
	var xhr = new XMLHttpRequest();

   	document.getElementById('pss').innerHTML = '';
	xhr.open("GET", url);

	xhr.setRequestHeader("Accept", "application/json");
	xhr.setRequestHeader("Content-Type", "application/json");

	xhr.onreadystatechange = function () {

		if (xhr.readyState === 4) {
			pss = '';
			data = JSON.parse(xhr.responseText);
console.log(data);
			for (var key in data) {
				value = data[key];
				if (value.dec) {
console.log(value);
					pss = pss + key + ' [' + value.dm.value + ' pc/cc]' + ' [' + value.period.value + ' ms]' + '<br>';
				}
			}
      if (pss == '') { pss = 'No matches'}
    			document.getElementById('pss').innerHTML = pss;
   		}
	};

	xhr.send();
}

