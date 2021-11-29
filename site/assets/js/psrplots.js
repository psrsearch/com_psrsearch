/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */


function psr_profile_plot(element, width, height, rawdata)
{
    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 50 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var data = { width: rawdata.length, height: 1, content: [] }

    data.content = rawdata.concat(rawdata);
    data.width = data.width * 2

    d3.selectAll("svg").remove()
    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    // Build X scales and axis
    var x = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain(d3.range(0,data.width))

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,.50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom(x).scale(xScale)

    svg.append("g")
      .attr("transform", "translate(0," + (chart.height +2) + ")")
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(xAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");

    // Build Y scales and axis
    var y = d3.scaleLinear()
      .domain( d3.extent(rawdata) )
      .range([ chart.height, 0 ]);

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])

    const yAxis = d3.axisLeft().scale(yScale).tickSize(0)

    svg.append('g')
      .attr('transform', 'translate(-2,0)')
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+50)
      .text("Intensity");
console.log(rawdata)
    // Add the line
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", 1.5)
      .attr("d", d3.line()
        .x(function(d,i) { console.log("x = " + i); return x(i); })
        .y(function(d) { console.log("y = " + d) ;return y(d); })
        )
}

function psr_tvp_plot(element, width, height, rawdata)
{
    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 50 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var px = { width:4, height: 8 }
    //var data = { width: 64, height: 64, content: [] }
    var data = { width: 63, height: 64, content: [] }

    // incoming data needs to include width and height, we have hard coded 64x64 here

    for(y = 0; y < data.height; y++)
    {
      rawdata[y].pop()
        //data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
	//data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));

        data.content.push.apply(data.content, rawdata[y])
        data.content.push.apply(data.content, rawdata[y])
    }

    data.width = data.width * 2

    px.width = chart.width / data.width;
    px.height = chart.height / data.height;

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
        .style("shape-rendering","crispEdges")

    // Build X scales and axis:
    var x = d3.scalePoint()
      .range([ 0, chart.width-px.width ])
      .domain( d3.range(data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,.50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom().scale(xScale);

    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height + 2) + ')')
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(xAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");

    // Build Y scales and axis:
    var y = d3.scalePoint()
      .range([ chart.height-px.height, 0])
      .domain( d3.range(data.height) )

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])
      .domain( [data.height, 0] );

    const yAxis = d3.axisLeft().scale(yScale).ticks(5);

    svg.append('g')
      .attr('transform', 'translate(-2,0)')
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+50)
      .text("Time (s)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .domain(d3.extent(data.content))
      .range(["black","white"]);

    // Build plot
    svg.selectAll()
      .data(data.content)
      .enter()
      .append("rect")
      .attr("x", function(d,i) { return x(i%126); })
      .attr("y", function(d,i) { return y(Math.floor(i/126)) })
      .attr("width", px.width)
      .attr("height", px.height)
      .style("fill", function(d) { return colormap(d)} )
}

function psr_fvp_plot(element, width, height, lowfreq, highfreq, rawdata)
{
    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 50 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var px = { width:4, height: 8 }
    var data = { width: 62, height: 62, content: [] }
    //var data = { width: 64, height: 64, content: [] }
    var freq = { min: lowfreq, max: highfreq }

    // incoming data needs to include width and height, we have hard coded 64x64 here
    // incoming data needs to include min and max frequency for axis labels, hardcoded a sample here

    rawdata.pop()
    rawdata.pop()
    for(y = 0; y < rawdata.length; y++)
    {
        zeroes =[0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0]
        rawdata[y].pop()
        rawdata[y].pop()
        console.log("llength = " + rawdata[y].length)
        //if (y > 61)  
        //{
        //  data.content.push.apply(data.content, zeroes)
        //  data.content.push.apply(data.content, zeroes)
       // }
        //else
         {
          //data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
	//data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
          data.content.push.apply(data.content, rawdata[y])
          data.content.push.apply(data.content, rawdata[y])
        }
    }

    data.width = data.width * 2

    px.width = chart.width / data.width;
    px.height = chart.height / data.height;

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
        .style("shape-rendering","crispEdges")

    // Build X scales and axis:
    var x = d3.scalePoint()
      .range([ 0, chart.width-px.width ])
      .domain( d3.range(data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom().scale(xScale);

    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height + 2) + ')')
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(xAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");

    // Build Y scales and axis
    var y = d3.scalePoint()
      .range([ chart.height-px.height, 0])
      .domain( d3.range(data.height) )

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])
      .domain( [freq.max.toFixed(2), freq.min.toFixed(2)] )

    const yAxis = d3.axisLeft().scale(yScale).ticks(5);

    svg.append('g')
      .attr('transform', 'translate(-2,0)')
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+85)
      .text("Frequency (MHz)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .range(["black","white"])
      .domain(d3.extent(data.content))
    // Build plot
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
    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 50 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var data = { width: rawdata.length, height: 1, content: [] }

    data.content = rawdata

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    // Build X scales and axis
    var x = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain(d3.range(0,data.width))

    const xScale = d3.scaleLinear()
      .range([ 0, chart.width-1 ])
      .domain( [lowdm,highdm] )

    const xAxis = d3.axisBottom(x).scale(xScale).ticks(3)

    svg.append("g")
      .attr("transform", "translate(0," + (chart.height + 2) + ")")
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(xAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("DM (pc/cm³)");

    // Build Y scales and axis:
    function yValue(d) { return d; }

    var y = d3.scaleLinear()
      .range([ chart.height, 0 ])
      .domain( d3.extent(data.content) )


    const yScale = d3.scaleLinear()
      .range([ chart.height, 0 ])
      .domain( d3.extent(data.content) )

    yAxis = d3.axisLeft(y).scale(yScale).ticks(3)

    svg.append("g")
      .style('font-family', 'inherit')
      .style('color', 'black')
      .call(yAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+75)
      .text("Reduced  χ²");

    // Build plot
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", 1.5)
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
			gdm = "<p>max DM = " + maxdm + " pc/cm<sup>3</sup></p>";
			//gdm = "For <b>DM = " + dm + " pc/cc,</b> find <b>distance = " + distance + " pc</b> with the YMW16 model. Along this LOS, <b> max DM = " + maxdm + " pc/cc";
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
			for (var key in data) {
				value = data[key];
				if (value.dec) {
					pss = pss + key + '<br>';
				}
			}
    			document.getElementById('pss').innerHTML = pss;
   		}
	};

	xhr.send();
}

