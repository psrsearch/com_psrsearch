d3.json("/api/psrsearch/survey/ao327/57865/J164000+223/1/TvP").then(rawdata=> {

    var chart = { width: 512, height: 512 }
    var margin = { top: 30, right: 30, bottom: 60, left: 60 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var px = { width:4, height: 8 }
    var data = { width: 64, height: 64, content: [] }
    var freq = { min: 3292.62, max: 361.375 }

    for(y = 0; y < data.height; y++)
    {
        data.content = data.content.concat(rawdata.slice( y*data.width, y*data.width+data.width));
	data.content = data.content.concat(rawdata.slice( y*data.width, y*data.width+data.width));
    }

    data.width = data.width * 2

    // append the svg object to the body of the page
    var svg = d3.select("#chart2")
    .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    // Build X scales and axis:
    var x = d3.scalePoint()
      .range([ 0, chart.width-px.width ])
      .domain( d3.range(data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0.00,0.25,0.50,0.75,1.0,1.25,1.50,1.75,2.0] )

    const xAxis = d3.axisBottom().scale(xScale);

    svg.append('g')
        .attr('transform', 'translate(0,' + (chart.height + 2) + ')')
        .call(xAxis)

    svg.append("text")
        .attr("text-anchor", "end")
        .attr("y", -margin.left+20)
        .attr("x", -margin.top-chart.height/2+50)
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
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Time (s)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .domain(d3.extent(rawdata))
      .range(["black","white"]);

    // Build plot
    svg.selectAll()
      .data(data.content)
      .enter()
      .append("rect")
      .attr("x", function(d,i) { return x(i%128); })
      .attr("y", function(d,i) { return y(Math.floor(i/128)) })
      .attr("width", px.width)
      .attr("height", px.height)
      .style("fill", function(d) { return colormap(d)} )

})
