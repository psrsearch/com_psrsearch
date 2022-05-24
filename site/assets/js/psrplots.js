/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2021 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

function psr_snr_histo(element, width, height, data)
{
  var chart = { width: width, height: height }
  var margin = { top: 2, right: 0, bottom: 0, left: 20 };

  min = d3.min(data, function(d) { return d[2]; })
  max = d3.max(data, function(d) { return d[2]; })
  min = Math.floor(min)
  max = Math.ceil(max)

  // X scale
  var x = d3.scaleLinear()
    .domain([min,max])
    .range([0, chart.width-1])

  // set the parameters for the histogram
  var histogram = d3.histogram()
    .value(function(d) {return d[2]; })
    .domain(x.domain()) 
    // .thresholds(x.ticks(5))

  // And apply this function to data to get the bins
  var bins = histogram(data)

  var pdata = []
  pdata.push( [ 0, 0 ] )

  for(i = 0; i < bins.length; i++)
  {
      pdata.push( [ bins[i].x0, bins[i].length ] )
      pdata.push( [ bins[i].x1, bins[i].length ] )
      lastx = bins[i].x1
  }

  pdata.push( [ lastx, 0 ] )

  // append the svg object to the body of the page
  var svg = d3.select("#chart1")
    .append("svg")
      .attr("viewBox",`0 0 50 70`)
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  const xAxisGenerator = fc.axisLabelRotate(fc.axisBottom(x).ticks(3).tickSizeOuter(0).tickSizeInner(2));

  xAxis = svg.append("g")
    .attr("transform", "translate(0," + (chart.height - 0) + ")")
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr("stroke-width","0.1")
    .call(xAxisGenerator);

  xAxis.select(".domain")
    .attr("stroke-width","0.1")

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 20)
    .style('font-size', '.2rem')
    .text("Signal-to-Noise");

  // Y axis: scale and draw:
  var y = d3.scaleLinear()
    .domain([0, d3.max(bins, function(d) { return d.length; })])
    .range([height, 0])
    .nice();

  const yScale = d3.scalePoint()
    .range([ 0, chart.height-1 ])

  const yAxisGenerator = d3.axisLeft(y).ticks(5).tickSizeOuter(0).tickSizeInner(2)

  yAxis = svg.append('g')
    .attr('transform', 'translate(0,0)')
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr('stroke-width','0.1')
    .call(yAxisGenerator)

  yAxis.select(".domain")
    .attr("stroke-width","0.1")

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("transform", "rotate(-90)")
    .attr("y", -margin.left+4)
    .attr("x", -chart.height/2)
    .style('font-size', '.2rem')
    .text("Number of Pulses");

  // append the bar rectangles to the svg element

  svg.selectAll("rect")
    .data(bins)
    .enter()
    .append("rect")
      .attr("x", 1)
      .attr("transform", function(d) { return "translate(" + x(d.x0) + "," + y(d.length) + ")"; })
      .attr("width", function(d) { return x(d.x1) - x(d.x0)  ; })
      .attr("height", function(d) { return height - y(d.length); })
      .style("fill", "none")
      .style('stroke-width',0.25)
      .style('stroke','black')

  // append the bar rectangles to the svg element
/*
  svg.append("path")
    .datum(pdata)
    .attr("fill", "none")
    .attr("stroke", "steelblue")
    .attr("stroke-width", 1)
    .attr("d", d3.line()
      .x(function(d) { console.log(d); return x(d[0]); })
      .y(function(d) { return y(d[1]); }) 
      )
*/
}

function psr_dm_histo(element, width, height, data)
{
  var chart = { width: width, height: height }
  var margin = { top: 2, right: 0, bottom: 0, left: 20 };

  min = d3.min(data, function(d) { return d[0]; })
  max = d3.max(data, function(d) { return d[0]; })
  //min = Math.floor(min)
  //max = Math.ceil(max)

  // X scale
  var x = d3.scaleLinear()
    .domain([min,max])
    .range([0, chart.width-1])
    .nice()

  // set the parameters for the histogram
  var histogram = d3.histogram()
    .value(function(d) {return d[0]; })
    .domain(x.domain())
    //.thresholds(10)

  // And apply this function to data to get the bins
  var bins = histogram(data);

  var pdata = []
  pdata.push( [ 0, 0 ] )

  for(i = 0; i < bins.length; i++)
  {
      pdata.push( [ bins[i].x0, bins[i].length ] )
      pdata.push( [ bins[i].x1, bins[i].length ] )
      lastx = bins[i].x1
  }

  pdata.push( [ lastx, 0 ] )

  // append the svg object to the body of the page
  var svg = d3.select("#chart2")
    .append("svg")
      .attr("viewBox",`0 0 50 70`)
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  
  const xAxisGenerator = fc.axisLabelRotate(fc.axisBottom(x).ticks(3).tickSizeOuter(0).tickSizeInner(2));

  xAxis = svg.append("g")
    .attr("transform", "translate(0," + (chart.height - 0) + ")")
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr("stroke-width","0.1")
    .call(xAxisGenerator);

  xAxis.select("domain")
    .attr("stroke-width","0.1")

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 20)
    .style('font-size', '.2rem')
    .text("DM (pc cm⁻³)")

  // Y axis: scale and draw:
  var y = d3.scaleLinear()
    .domain([0, d3.max(bins, function(d) { return d.length; })])
    .range([height, 0])
    .nice()

  const yScale = d3.scalePoint()
    .range([ 0, chart.height-1 ])

  const yAxisGenerator = d3.axisLeft(y).ticks(5).tickSizeOuter(0).tickSizeInner(2)

  yAxis = svg.append('g')
    .attr('transform', 'translate(0,0)')
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr("stroke-width", "0.1")
    .call(yAxisGenerator)

  yAxis.select(".domain")
    .attr("stroke-width","0.1")
    
  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("transform", "rotate(-90)")
    .attr("y", -margin.left+4)
    .attr("x", -chart.height/2)
    .style('font-size', '.2rem')
    .text("Number of Pulses");

  // append the bar rectangles to the svg element

  svg.selectAll("rect")
    .data(bins)
    .enter()
    .append("rect")
      .attr("x", 1)
      .attr("transform", function(d) { return "translate(" + x(d.x0) + "," + y(d.length) + ")"; })
      .attr("width", function(d) { return x(d.x1) - x(d.x0)  ; })
      .attr("height", function(d) { return height - y(d.length); })
      .style("fill", "none")
      .style('stroke-width',0.25)
      .style('stroke','black')

  // append the bar rectangles to the svg element
  /*
  svg.append("path")
    .datum(pdata)
    .attr("fill", "none")
    .attr("stroke", "steelblue")
    .attr("stroke-width", 1)
    .attr("d", d3.line()
      .x(function(d) { console.log(d); return x(d[0]); })
      .y(function(d) { return y(d[1]); }) 
      )
  */
}

function psr_sigma_vs_dm(element, width, height, data)
{
  var chart = { width: width, height: height }
  var margin = { top: 2, right: 0, bottom: 0, left: 20 };

  minDM = d3.min(data, function(d) { return d[0]; })
  maxDM = d3.max(data, function(d) { return d[0]; })
  minS = d3.min(data, function(d) { return d[2]; })
  maxS = d3.max(data, function(d) { return d[2]; })

  // X axis: scale and draw:
  var x = d3.scaleLinear()
    .domain([minDM,maxDM])
    .range([0, chart.width-1])
    .nice()

  // append the svg object to the body of the page
  var svg = d3.select("#chart3")
    .append("svg")
      .attr("viewBox",`0 0 90 180`)
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  
  const xAxisGenerator = fc.axisLabelRotate(fc.axisBottom(x).ticks(3).tickSizeOuter(0).tickSizeInner(2));

  xAxis = svg.append("g")
    .attr("transform", "translate(0," + (chart.height - 0) + ")")
    .style('font-family', 'inherit')
    .style('font-size', '.4vw')
    .attr('stroke-width', '0.1')
    .call(xAxisGenerator)

  xAxis.select(".domain")
    .attr("stroke-width","0.1")

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 30)
    .style('font-size', '.5vw')
    .text("DM (pc cm⁻³)")

  // Y axis: scale and draw:
  var y = d3.scaleLinear()
    .domain([minS, maxS])
    .range([height-1, 0])
    .nice()

  const yScale = d3.scalePoint()
    .range([ 0, chart.height-1 ])

  const yAxisGenerator = d3.axisLeft(y).ticks(5).tickSizeOuter(0).tickSizeInner(2)

  yAxis = svg.append('g')
    .attr('transform', 'translate(0,0)')
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr("stroke-width", "0.1")
    .call(yAxisGenerator)

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("transform", "rotate(-90)")
    .attr("y", -margin.left+4)
    .attr("x", -chart.height/2)
    .style('font-size', '.2rem')
    .text("Signal-to-Noise");

  // append the bar rectangles to the svg element

  svg.selectAll("rect")
    .data(data)
    .enter()
    .append("rect")
      .attr("x", function(d) { return x(d[0])})
      .attr("y", function(d) { return y(d[2])})
      .attr("width", 0.7)
      .attr("height", 0.7)
}

function psr_dm_vs_time(element, width, height, data, minDM = undefined, maxDM = undefined)
{
  var chart = { width: width, height: height }
  var margin = { top: 2, right: 0, bottom: 50, left: 20 };
  var plot = { width: chart.width - margin.left - margin.right, height: chart.height - margin.top - margin.bottom };
  minT = d3.min(data, function(d) { return d[1]; })
  maxT = d3.max(data, function(d) { return d[1]; })
  
  if (minDM == undefined) {
    minDM = d3.min(data, function(d) { return d[0]; })
  }

  if (maxDM == undefined) {
    maxDM = d3.max(data, function(d) { return d[0]; })
  }

  //minDM=500;
  //maxDM=1000;

  // X axis: scale and draw:
  var x = d3.scaleLinear()
  .domain([minT,maxT])
  .range([0, plot.width-1])
  .nice()

  d3.select(element).selectAll("svg").remove()

  // append the svg object to the body of the page
  var svg = d3.select(element)
    .append("svg")
      .attr("viewBox", '0 0 ' + chart.width + ' ' + chart.height )
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")");


  const xAxisGenerator = fc.axisLabelRotate(fc.axisBottom(x).ticks(5).tickSizeOuter(0).tickSizeInner(2));

  svg.append("g")
    .attr("transform", "translate(0," + (chart.height - 0) + ")")
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr('stroke-width', '0.1')
    .call(xAxisGenerator);

  xAxis.select(".domain")
    .attr("stroke-width","0.1")

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height+20)
    .style('font-size', '.2rem')
    .text("Time (s)")

  // Y axis: scale and draw:
  var y = d3.scaleLinear()
    .domain([minDM, maxDM])
    .range([plot.height-1, 0])
    .nice()

  const yScale = d3.scalePoint()
    .range([ 0, chart.height-1 ])

  const yAxisGenerator = d3.axisLeft(y).ticks(5).tickSizeOuter(0).tickSizeInner(2)

  svg.append('g')
    .attr('transform', 'translate(0,0)')
    .style('font-family', 'inherit')
    .style('font-size', '.2rem')
    .attr("stroke-width", "0.1")
    .call(yAxisGenerator)

  svg.append("text")
    .attr("text-anchor", "middle")
    .attr("transform", "rotate(-90)")
    .attr("y", -margin.left+4)
    .attr("x", -chart.height/2)
    .style('font-size', '.2rem')
    .text("DM (pc cm⁻³)")

  // append the bar rectangles to the svg element

  svg.selectAll("rect")
    .data(data
      .filter(function(v) {  return v[0] > minDM && v[0] < maxDM;})
    )
    .enter()
    .append("rect")
      .attr("x", function(d) { return x(d[1])})
      .attr("y", function(d) { return y(d[0])})
      .attr("width", 0.7)
      .attr("height", 0.7)
}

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

    const xAxisGenerator = d3.axisBottom(x).scale(xScale).ticks(5).tickSizeOuter(0).tickSizeInner(3);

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
			for (var key in data) {
				value = data[key];
				if (value.dec) {
					pss = pss + key + ' [' + value.dm.value + ' pc/cc]' + ' [' + value.period.value + ' ms]' + '<br>';
				}
			}
      if (pss == '') { pss = 'No matches'}
    			document.getElementById('pss').innerHTML = pss;
   		}
	};

	xhr.send();
}

