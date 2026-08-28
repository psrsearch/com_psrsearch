/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2021-2022 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

var snr_threshold = 5.5;

function psr_snr_histo(element, data)
{
  var plot   = { width: 92.59, height: 100 }
  var margin = { top: 1, right: 1, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }

  //data = data.filter(function(d) {  return d[2] >= snr_threshold });

  var minSNR = d3.min(data, function(d) { return d[2] })
  var maxSNR = d3.max(data, function(d) { return d[2] })
  var x = d3.scaleLinear()
    .domain([snr_threshold, Math.trunc(maxSNR)+3])
    .range([0, chart.width-1])

  var thresholds = []
  
  for (let i = x.domain()[0]; i <= x.domain()[1]; i = i + 1) { thresholds.push(i) }

  var histogram = d3.histogram()
    .value(function(d) { return d[2] })
    .domain(x.domain()) 
    .thresholds(thresholds)

  var bins = histogram(data);

  var svg = d3.select(element)
    .append("svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox","0 0 92.59 100")
     .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  var xTickValues = []
  for (let i = Math.floor(minSNR); i < Math.floor(maxSNR) + 3 ; i += 0.2 ) {  (i >= snr_threshold) && xTickValues.push(i.toFixed(5)) }

  var bottomAxisGenerator = fc.axisBottom(x)
    .tickValues(xTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat( function(x) { if (x.endsWith(".00000")) { return parseInt(x) }})
    .tickPadding(5)

  var topAxisGenerator = fc.axisTop(x)
    .tickValues(xTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")
  
  var bottomAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr("stroke-width",".5")
    .call(bottomAxisGenerator);

  var topAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("stroke-width",".5")
    .call(topAxisGenerator);
  
  bottomAxis.selectAll('.tick path').each(function(d,i){ if (!xTickValues[i].endsWith(".00000"))  { d3.select(this).attr('d','M0,0L0,-1') } })
  topAxis.selectAll('.tick path').each(function(d,i){ if (!xTickValues[i].endsWith(".00000"))  { d3.select(this).attr('d','M0,0L0,1') } })

  svg.append("text")
    .style('font-size', '.4rem')
    .style('font-family', 'sans-serif')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("Signal—to—Noise");

  var y = d3.scaleLog()
    .domain([0.5, d3.max(bins, function(d) { return 2*d.length })])
    .range([chart.height-1, 0])

  const LogValues = [0.1,0.2,0.3,0.4,0.5,0.6,0.7,0.8,0.9,1,2,3,4,5,6,7,8,9,10,20,30,40,50,60,70,80,90,100,200,300,400,500,600,700,800,900,1000,2000,3000,4000,5000,6000,7000,8000,9000,10000,20000,30000,40000,50000,60000,70000,80000,90000]
  
  var yTickValues = []

  for(let i = 0; i < LogValues.length; i++) {
      if (LogValues[i] >= y.domain()[0] && LogValues[i] <= y.domain()[1]) {
        yTickValues.push( LogValues[i].toFixed(5))
      }
  }

  var leftAxisGenerator = fc.axisLeft(y)
    .tickValues(yTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat( function(x) { if (x.startsWith("1")) { return parseInt(x) }})

  var rightAxisGenerator = fc.axisRight(y)
    .tickValues(yTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var leftAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(0,0)')
    .attr('stroke-width','.5')
    .call(leftAxisGenerator)

  var rightAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4erm')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr('stroke-width','.5')
    .call(rightAxisGenerator)

  // yoffsets for labels of different lengths so they are centered when rotated, kinda hackish
  const yofs = [ 0, -1.5, -3.5, -5.5, -7.5, -9.5, -11.5 ];

  // rotate/translate all labels on left axis 
  leftAxis.selectAll("text").each(function(d,i) { ofs = yofs[parseInt(yTickValues[i]).toFixed(0).length]; d3.select(this).attr('transform', 'translate(-5,'+ofs+') rotate(-90)') })
  // shorten minor ticks on right axis
  rightAxis.selectAll('.tick path').each(function(d,i){ if (!yTickValues[i].startsWith("1")) { d3.select(this).attr('d','M0,0L-1,0') } })
  // shorten minor ticks on left axis
  leftAxis.selectAll('.tick path').each(function(d,i){ if (!yTickValues[i].startsWith("1")) { d3.select(this).attr('d','M0,0L1,0') } })

  svg.append("text")
    .style('font-size', '.4rem')
    .style('font-family', 'sans-serif')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("Number of Pulses");

  var p = svg.selectAll("line").data(bins).enter()

  p.append('line')
      .attr("x1",function(d) { return x(d.x0) } )
      .attr("y1",function(d) { return (d.length) ? y(d.length) : y(0.5) })
      .attr("x2",function(d) { return x(d.x1) } )
      .attr("y2",function(d) { return (d.length) ? y(d.length) : y(0.5) })
      .attr("stroke", "black")
      .attr("stroke-width", ".5")

  p.append('line')
      .attr("x1",function(d) { return x(d.x1) } )
      .attr("y1",function(d) { return (d.length) ? y(d.length) : y(0.5)})
      .attr("x2",function(d) { return x(d.x1) } )
      .attr("y2",function(d,i) { if ((i+1) >= bins.length) { return y(0.5) } else { return (bins[i+1].length) ? y(bins[i+1].length) : y(0.5) }})
      .attr("stroke", "black")
      .attr("stroke-width", ".5")
}

function psr_dm_histo(element, data)
{
  var plot   = { width: 92.59, height: 100 }
  var margin = { top: 1, right: 1, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }

  //data = data.filter(function(d) {  return d[2] >= snr_threshold });

  var minDM = d3.min(data, function(d) { return d[0] })
  var maxDM = d3.max(data, function(d) { return d[0] })
  var minSNR = d3.min(data, function(d) { return d[2] })
  var maxSNR = d3.max(data, function(d) { return d[2] })
  var minT = d3.min(data, function(d) { return d[1] })
  var maxT = d3.max(data, function(d) { return d[1] })

  var x = d3.scaleLinear()
    .domain([minDM-0.5,maxDM+0.5])
    .range([0, chart.width-1])

  var thresholds = []

  for (let i = x.domain()[0]-.05; i <= x.domain()[1]; i += 0.1 ) { thresholds.push(i) }

  var histogram = d3.histogram()
    .value(function(d) {return d[0]; })
    .domain(x.domain())
    .thresholds(thresholds)

  var bins = histogram(data);

  var svg = d3.select(element)
    .append("svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox","0 0 92.59 100")
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");
      
  var bottomAxisGenerator = fc.axisBottom(x)
    .ticks(20)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(5)

  var topAxisGenerator = fc.axisTop(x)
    .ticks(20)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var bottomAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr("stroke-width","0.5")
    .call(bottomAxisGenerator);

  var topAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("stroke-width","0.5")
    .call(topAxisGenerator);
  
  bottomAxis.selectAll('.tick text').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).remove() } })
  bottomAxis.selectAll('.tick path').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).attr('d','M0,0L0,-1') } })
  topAxis.selectAll('.tick path').each(function(d,i){  if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L0,1') }})

  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("DM (pc cm⁻³)")

  var y = d3.scaleLinear()
    .domain([0.0, 1.4+d3.max(bins, function(d) { return d.length })])
    .range([chart.height-1, 0])

  var leftAxisGenerator = fc.axisLeft(y)
    .ticks(21)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(1)

  var rightAxisGenerator = fc.axisRight(y)
    .ticks(21)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var leftAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(0,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  rightAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr("stroke-width", ".5")
    .call(rightAxisGenerator)

  leftAxis.selectAll("text").each(function(d,i) { d3.select(this).attr('transform', 'translate(-5,-1.5) rotate(-90)') })
  leftAxis.selectAll('.tick text').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).remove() } }) 
  rightAxis.selectAll('.tick path').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).attr('d','M0,0L-1,0') } })
  leftAxis.selectAll('.tick path').each(function(d,i){  if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L1,0') }})
  
  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("Number of Pulses");
  
  var p = svg.selectAll("line").data(bins).enter()

  p.append('line')
    .attr("x1",function(d) { return x(d.x0) } )
    .attr("y1",function(d) { return y(0) })
    .attr("x2",function(d) { return x(d.x0) } )
    .attr("y2",function(d) { return y(d.length) })
    .attr("stroke", "black")
    .attr("stroke-width", ".15")

  p.append('line')
      .attr("x1",function(d) { return x(d.x0) } )
      .attr("y1",function(d) { return y(d.length) })
      .attr("x2",function(d) { return x(d.x1) } )
      .attr("y2",function(d) { return y(d.length) })
      .attr("stroke", "black")
      .attr("stroke-width", ".15")

  p.append('line')
      .attr("x1",function(d) { return x(d.x1) } )
      .attr("y1",function(d) { return y(d.length) } )
      .attr("x2",function(d) { return x(d.x1) } )
      .attr("y2",function(d,i) { return y(0) } )
      .attr("stroke", "black")
      .attr("stroke-width", ".15")

}

function psr_sigma_vs_dm(element, data)
{
  var plot   = { width: 92.59, height: 100 }
  var margin = { top: 1, right: 1, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }

  //data = data.filter(function(d) {  return d[2] >= snr_threshold;});

  var minDM  = d3.min(data, function(d) { return d[0] })
  var maxDM  = d3.max(data, function(d) { return d[0] })
  var minSNR = d3.min(data, function(d) { return d[2] })
  var maxSNR = d3.max(data, function(d) { return d[2] })
  var minT = d3.min(data, function(d) { return d[1] })
  var maxT = d3.max(data, function(d) { return d[1] })

  var x = d3.scaleLinear()
    .domain([minDM,maxDM])
    .range([0, chart.width-1])

  const container = d3.select(element);

  var svg = container
    .append("svg:svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("class", "sigmadm-svg-plot")
      .attr("viewBox","0 0 92.59 100")
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  var bottomAxisGenerator = fc.axisBottom(x)
    .ticks(20)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(5)

  var topAxisGenerator = fc.axisTop(x)
    .ticks(20)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var bottomAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr('stroke-width', '0.5')
    .call(bottomAxisGenerator)

  var topAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('stroke-width', '0.5')
    .call(topAxisGenerator)

  bottomAxis.selectAll('.tick text').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).remove() } })  
  bottomAxis.selectAll('.tick path').each(function(d,i){ if (![0,5,10,15,20].includes(i)) {  d3.select(this).attr('d','M0,0L0,-1') } })
  topAxis.selectAll('.tick path').each(function(d,i){  if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L0,1') }})
  
  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("DM (pc cm⁻³)")

  var y = d3.scaleLinear()
    .domain([snr_threshold, Math.ceil(maxSNR)+2])
    .range([chart.height-1, 0])


  var yTickValues = []

  for (let i = 0; i <= y.domain()[1]; i += .2 ) { if (i >= snr_threshold) { yTickValues.push(i) } }

  var leftAxisGenerator = fc.axisLeft(y)
    //.tickValues(yTickValues)
    .ticks(6)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(1)

  var rightAxisGenerator = fc.axisRight(y)
    .tickValues(yTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var leftAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(0,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  var rightAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr("stroke-width", ".5")
    .call(rightAxisGenerator)

  leftAxis.selectAll("text").each(function(d,i) { d3.select(this).attr('transform', 'translate(-5,-1.7) rotate(-90)') })
  //leftAxis.selectAll('.tick text').each(function(d,i){ if (!yTickValues[i].toFixed(1).endsWith(".0")) {  d3.select(this).remove() } })  
  rightAxis.selectAll('.tick path').each(function(d,i){ if (!yTickValues[i].toFixed(1).endsWith(".0"))  { d3.select(this).attr('d','M0,0L-1,0') } })
  leftAxis.selectAll('.tick path').each(function(d,i){ if (!yTickValues[i].toFixed(1).endsWith(".0"))  { d3.select(this).attr('d','M0,0L1,0') } })

  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("Signal—to—Noise");

  // Init Canvas

  const canvasChart = container.append('canvas').attr('class', 'canvas-plot');
  const context = canvasChart.node().getContext('2d');

  function updateCanvas() { 
    console.log('Start SNR updateCanvas');

    e = document.getElementById('chart3');
    leftAxis = document.querySelector('#chart3 > svg > g > g:nth-child(4) > path');
    bottomAxis = document.querySelector('#chart3 > svg > g > g:nth-child(1) > path');
    
    if (e == null || leftAxis == null || bottomAxis == null) {
      console.log('missing sigma v dm plot container or axis elements')
      return;
    }

    leftAxisRect = leftAxis.getBoundingClientRect();
    bottomAxisRect = bottomAxis.getBoundingClientRect();
    eRect = e.getBoundingClientRect();

    height = leftAxisRect.height;
    width = bottomAxisRect.width;
    bottom = eRect.bottom - bottomAxisRect.bottom;
    left = leftAxisRect.left - eRect.left;

    var ex = d3.scaleLinear().domain([minDM, maxDM]).range([0, width])
    var ey = d3.scaleLinear().domain([snr_threshold, Math.ceil(maxSNR)+2]).range([height, 0])

    canvasChart.attr('width', width)
    canvasChart.attr('height', height) 
    canvasChart.style('bottom', bottom+"px")
    canvasChart.style('left', left+"px")

    context.fillStyle = 'black';
    
    data.map(d => {
      context.beginPath();
      context.arc(ex(d[0]), ey(d[2]), 1.2, 0, 2*Math.PI, true);
      context.fill();
    })

    console.log('End updateCanvas');
  }

  window.addEventListener('resize', updateCanvas);

  updateCanvas();

  // svg.selectAll("circle")
  //  .data(data)
  //  .enter()
  //  .append("circle")
  //    .attr("cx", function(d) { return x(d[0]) })
  //    .attr("cy", function(d) { return y(d[2]) })
  //    .attr("r", ".7")
}

function psr_dm_vs_time(element, data)
{
  var plot   = { width: 262, height: 134 }
  var margin = { top: 0, right: 0, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }

  //data = data.filter(function(d) {  return d[2] >= snr_threshold;});

  var minDM  = d3.min(data, function(d) { return d[0] })
  var maxDM  = d3.max(data, function(d) { return d[0] })
  var minSNR = d3.min(data, function(d) { return d[2] })
  var maxSNR = d3.max(data, function(d) { return d[2] })
  var minT = d3.min(data, function(d) { return d[1] })
  var maxT = d3.max(data, function(d) { return d[1] })
  var snr_range = maxSNR - snr_threshold

  var x = d3.scaleLinear()
    .domain([0, 59])
    .range([0, chart.width-1])

  const container = d3.select(element);

  const svg = container
    .append("svg:svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr('class', 'svg-plot')
      .attr("viewBox","0 0 262 134")
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  var xTickValues = []

  for (let i = 0; i < 60; i += 2 ) { xTickValues.push(i) }
  
  var bottomAxisGenerator = fc.axisBottom(x)
    .tickValues(xTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(5)

  var topAxisGenerator = fc.axisTop(x)
    .tickValues(xTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")

  var bottomAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr('stroke-width', '0.5')
    .call(bottomAxisGenerator)

  var topAxis = svg.append("g")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('stroke-width', '0.5')
    .call(topAxisGenerator)

  bottomAxis.selectAll('.tick text').each(function(d,i){ if (![0,10,20,30,40,50,60].includes(xTickValues[i])) {  d3.select(this).remove() } })     
  bottomAxis.selectAll('.tick path').each(function(d,i){ if (![0,10,20,30,40,50].includes(xTickValues[i])) {  d3.select(this).attr('d','M0,0L0,-1') } })
  topAxis.selectAll('.tick path').each(function(d,i){  if (![0,10,20,30,40,50].includes(xTickValues[i])) { d3.select(this).attr('d','M0,0L0,1') }})
  
  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("Time (s)")

  var y = d3.scaleLinear()
    .domain([minDM, maxDM])
    .range([chart.height-1, 0])

  var yTickValues = []
  
  var dx = (maxDM-minDM)/21;
  
  for (let i = minDM; i <= maxDM; i += dx ) { yTickValues.push(i) }

  var leftAxisGenerator = fc.axisLeft(y)
    .tickValues(yTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat(d3.format("d"))
    .tickPadding(1)

  var rightAxisGenerator = fc.axisRight(y)
    .tickValues(yTickValues)
    .tickSizeOuter(0)
    .tickSizeInner(-1)
    .tickFormat("")

  var leftAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(0,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  var rightAxis = svg.append('g')
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr("stroke-width", ".5")
    .call(rightAxisGenerator)

  leftAxis.selectAll("text").each(function(d,i) { d3.select(this).attr('transform', 'translate(-5,-5.5) rotate(-90)') })
  leftAxis.selectAll('.tick text').each(function(d,i){if (![0,5,10,15,20].includes(i))  { d3.select(this).remove() } })
  rightAxis.selectAll('.tick path').each(function(d,i){ if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L-1,0') } })
  leftAxis.selectAll('.tick path').each(function(d,i){ if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L1,0') } })
  
  svg.append("text")
    .style('font-family', 'sans-serif')
    .style('font-size', '.4rem')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("DM (pc cm⁻³)")

  // Init Canvas

  const canvasChart = container.append('canvas').attr('class', 'canvas-plot');
  const context = canvasChart.node().getContext('2d');

  function updateCanvas() { 
    console.log('Start updateCanvas');
    
    e = document.getElementById('chart4');
    leftAxis = document.querySelector('#chart4 > svg > g > g:nth-child(4) > path');
    bottomAxis = document.querySelector('#chart4 > svg > g > g:nth-child(1) > path');

    if (e == null || leftAxis == null || bottomAxis == null) {
      console.log('missing sigma v dm plot container or axis elements')
      return;
    }

    leftAxisRect = leftAxis.getBoundingClientRect();
    bottomAxisRect = bottomAxis.getBoundingClientRect();
    eRect = e.getBoundingClientRect();

    height = leftAxisRect.height;
    width = bottomAxisRect.width;
    bottom = eRect.bottom - bottomAxisRect.bottom;
    left = leftAxisRect.left - eRect.left;

    var ex = d3.scaleLinear().domain([0, 59]).range([0, width])
    var ey = d3.scaleLinear().domain([minDM, maxDM]).range([height, 0])

    canvasChart.attr('width', width)
    canvasChart.attr('height', height) 
    canvasChart.style('bottom', bottom+"px")
    canvasChart.style('left', left+"px")

    context.fillStyle = 'black';

    data.map(d => {
      context.beginPath();
      intensity = (d[2]-snr_threshold)/snr_range; 
      intensity = 1+intensity*8;
      context.arc(ex(d[1]), ey(d[0]), intensity, 0, 2*Math.PI, true);
      context.fill();
    })

    console.log('End updateCanvas');
  }

  window.addEventListener('resize', updateCanvas);

  updateCanvas();

  //svg.selectAll("circle")
  //  .data(data)
  //  .enter()
  //  .append("circle")
  //    .attr("cx", function(d) { return x(d[1])})
  //    .attr("cy", function(d) { return y(d[0])})
  //    .attr("r", function(d) {
  //        intensity = (d[2]-snr_threshold)/snr_range; // scale sigma 0-1
  //        return (intensity*.7+.3) 
  //      }
  //    )
}

function psr_profile_plot(element, rawdata)
{
  var plot   = { width: 100, height: 100 }
  var margin = { top: 0, right: 1, bottom: 16, left: 6 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }
  var data = { width: rawdata.length, height: rawdata.length ? 1 : 0, content: [] }
  data.content = rawdata.concat(rawdata);

  data.width = data.width * 2

  var x2 = d3.scaleLinear().domain( [0,data.width] ).range( [0,chart.width-1] )
  var y2 = d3.scaleLinear().domain( d3.extent(rawdata) ).range( [chart.height-10,chart.height*.25] )


  var yh = y2.domain()[0] + (y2.domain()[1]-y2.domain()[0]) / 2.0;
  var avg = getAvg(rawdata)
  var sd =  getStandardDeviation(rawdata)
  var min = y2.domain()[0]
  var max = y2.domain()[1]

  var svg = d3.select(element)
    .append("svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox",`0 0 100 100`)
      .attr("data-width", data.width)
      .attr("data-height", data.height) 
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  if (data.width) {
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "black")
      .attr("stroke-width", '.7')
      .attr("d", d3.line()
        .x(function(d,i) { return x2(i) })
        .y(function(d) { return y2(d) })
        )

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-dasharray","1 2")
      .attr("stroke-width", '.7')
      .attr("x1",x2(-10))
      .attr("y1",y2(avg))
      .attr("x2",x2(105))
      .attr("y2",y2(avg))

    xr = 1

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(-5-xr))
      .attr("y1",y2(avg)-xr)
      .attr("x2",x2(-5+xr))
      .attr("y2",y2(avg)+xr)

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(-5+xr))
      .attr("y1",y2(avg)-xr)
      .attr("x2",x2(-5-xr))
      .attr("y2",y2(avg)+xr)

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(-5))
      .attr("y1",y2(avg+sd))
      .attr("x2",x2(-5))
      .attr("y2",y2(avg-sd))

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(-5-xr))
      .attr("y1",y2(avg+sd))
      .attr("x2",x2(-5+xr))
      .attr("y2",y2(avg+sd))

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(-5-xr))
      .attr("y1",y2(avg-sd))
      .attr("x2",x2(-5+xr))
      .attr("y2",y2(avg-sd))
  }
  else
  {
    svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height/2)
    .text("Data Not Available");
  }
  var x = d3.scaleLinear().domain( [0,2] ).range( [0, chart.width-1] )
  var y = d3.scaleLinear().domain( d3.extent(rawdata) ).range( [chart.height-1, 0] )
      
  var bottomAxisGenerator = fc.axisBottom(x)
    .ticks(25)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat( function(x,i) { if (!(i%5==0)) { return }  if (x.toFixed(5).endsWith(".00000")) { return parseInt(x) } return x.toFixed(1)})
    .tickPadding(5)

  var bottomAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr('stroke-width', '0.5')
    .call(bottomAxisGenerator)

  bottomAxis.selectAll('.tick path').each(function(d,i){ if (!(i%5==0)) {  d3.select(this).attr('d','M0,0L0,-1') } })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("Phase");

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", 10)
    .text("2 Pulses of Best Profile");
}

// TvP, subints
function psr_tvp_plot(element,  rawdata, t, p)
{
  var plot   = { width: 100, height: 100 }
  var margin = { top: 9, right: 2, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }
  var data = { width: rawdata.length ? rawdata[0].length : 0, height: rawdata.length, content: [] }

  for(let y = 0; y < data.height; y++)  {
      data.content.push.apply(data.content, rawdata[y])
      data.content.push.apply(data.content, rawdata[y])
  }

  data.width = data.width * 2

  var x2 = d3.scaleLinear().domain( [0, data.width] ).range( [0, chart.width] )
  var y2 = d3.scaleLinear().domain( [0, data.height] ).range( [chart.height, 0] )
  var colormap = d3.scaleLinear().domain(d3.extent(data.content)).range(["white","black"])
  var dx = Math.abs(x2(2)-x2(1))
  var dy = Math.abs(y2(2)-y2(1))

  var svg = d3.select(element)
    .append("svg")
      .style("shape-rendering","crispedges")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox","0 0 100 100")
      .attr("data-width", data.width)
      .attr("data-height", data.height) 
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

  // Draw filled black rectagle where the plot will go
  // leaving about a 2 pixel border. This fills in the missing
  // cirbers when 4 axis are used.

  svg.append("rect")
    .style("fill","white")
    .attr("height",chart.height+1.5)
    .attr("width",chart.width+1.5)
    .attr("x",-0.75)
    .attr("y",-0.75)

  if (data.width > 0)
  {
    // Draw matrix of rectangles for each datapoint in array
    svg.selectAll()
      .data(data.content)
      .enter()
      .append("rect")
        .style("fill", function(d) { return colormap(d) } )
        .attr("height", dy)
        .attr("width", dx)
        .attr("x", function(d,i) { return x2(i%data.width) })
        .attr("y", function(d,i) { return y2(1+Math.floor(i/data.width)) })

    // Draw error bar @TODO Not sure this is correct any more
    xh = x2.domain()[0] + ((x2.domain()[1] - x2.domain()[0])/2.0)
    ye = y2.domain()[0] - 7
    err = 1

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(xh)-x2(err))
      .attr("y1",ye)
      .attr("x2",x2(xh)+x2(err))
      .attr("y2",ye)
    
    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(xh)-x2(err))
      .attr("y1",ye-1.5)
      .attr("x2",x2(xh)-x2(err))
      .attr("y2",ye+1.5)

    svg.append("line")
      .attr("stroke", "black")
      .attr("stroke-width", '.4')
      .attr("x1",x2(xh)+x2(err))
      .attr("y1",ye-1.5)
      .attr("x2",x2(xh)+x2(err))
      .attr("y2",ye+1.5)
  }
  else
  {
    svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height/2)
    .text("Data Not Available");
  }

  // Top and Bottom axis use a linear scale 0 to p(hase) 
  var x = d3.scaleLinear().domain( [0,p] ).range( [0, chart.width] )

  // Generate bottom axis, display tick label numbers that are close to an integer as an integer
  var bottomAxisGenerator = fc.axisBottom(x)
    .ticks(20)
    .tickSize(-2)
    .tickSizeOuter(0)
    .tickFormat( function(x,i) { if (!(i%5==0)) { return }  if (x.toFixed(5).endsWith(".00000")) { return parseInt(x) } return x.toFixed(1)})
    .tickPadding(5)

  // Draw bottom axis
  var bottomAxis = svg.append('g')
    .attr("transform", "translate(0," + (chart.height+0.25) + ")")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .style("shape-rendering","geometricprecision")
    .attr("stroke-width", '0.5')
    .call(bottomAxisGenerator)
  
  // Shorten minor ticks on the bottom axis
  bottomAxis.selectAll('.tick path').each(function(d,i){ if (!(i%5==0)) {  d3.select(this).attr('d','M0,0L0,-1') } })

  // Draw axis label
  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("Phase");

  // Generate top axis (ticks only, no tick labels)
  var topAxisGenerator = fc.axisTop(x)
    .ticks(20)
    .tickSize(-2)
    .tickSizeOuter(0)
    .tickFormat("")
    .tickPadding(5)

  // Draw top axis
  var topAxis = svg.append('g')
    .attr('transform', 'translate(0,-0.5)')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .style("shape-rendering","geometricprecision")
    .attr('stroke-width', '0.5')
    .call(topAxisGenerator)

  // Minor ticks should poke above the top axis as well
  topAxis.selectAll('.tick path').each(function(d,i){  if (!(i%5==0)) { d3.select(this).attr('d','M0,-1L0,1') }})
  // Major ticks extend further above and below top axis
  topAxis.selectAll('.tick path').each(function(d,i){  if ((i%5==0)) { d3.select(this).attr('d','M0,-2L0,2') }})

  // Left and Right axis use a linear scale 0 to t(ime)

  // Rescale time/left axis to minutes if more than 999 seconds
  tunit = "s";

  if (t > 999)
  {
      tunit = "min";
      t = t / 60;
  }

  var y = d3.scaleLinear().domain( [0,t] ).range( [chart.height, 0] )

  var leftAxisGenerator = fc.axisLeft(y)
    .ticks(7)
    .tickSize(-2)
    .tickSizeOuter(0)
    .tickFormat( function(x,i) { if ((i%2==0)) { return x.toFixed(0) } } )
    .tickPadding(5)

  // Draw left axis
  var leftAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .style("shape-rendering","geometricprecision")
    .attr('transform', 'translate(-0.25,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  // rotate/translate all labels on left axis 
  leftAxis.selectAll("text").each(function(d,i) {  d3.select(this).attr('transform', 'translate(-5,-2.5) rotate(-90)') })
  // shorten minor ticks on left axis
  leftAxis.selectAll('.tick path').each(function(d,i){ if (!(i%2==0)) { d3.select(this).attr('d','M0,0L1,0') } })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("Time (" + tunit + ")");

  var rightAxisGenerator = fc.axisRight(y2)
    .ticks(12)
    .tickSize(2)
    .tickSizeOuter(0)
    .tickFormat("")
    .tickPadding(5)

  // Draw right axis
  var rightAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .style("shape-rendering","geometricprecision")
    .attr('transform', 'translate(' + (chart.width+0.25) + ',0)')
    .attr('stroke-width','.5')
    .call(rightAxisGenerator)

  // shorten minor ticks on right axis
  rightAxis.selectAll('.tick path').each(function(d,i){ if (!(i%5==0)) { d3.select(this).attr('d','M0,0L1,0') } })

}

function psr_fvp_plot(element, lowfreq, highfreq, rawdata)
{
  var plot   = { width: 100, height: 100 }
  var margin = { top: 0, right: 16, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }
  //var data = { width: rawdata[0].length, height: rawdata.length, content: [] }
  var data = { width: rawdata.length ? rawdata[0].length : 0, height: rawdata.length, content: [] }
  var freq = { min: lowfreq, max: highfreq }

  for(let y = 0; y < rawdata.length; y++)
  {
        data.content.push.apply(data.content, rawdata[y])
        data.content.push.apply(data.content, rawdata[y])
  }

  data.width = data.width * 2;

  var x2 = d3.scaleLinear().domain( [0, data.width-1] ).range( [0, chart.width-1] )
  var y2 = d3.scaleLinear().domain( [0, data.height-1] ).range( [chart.height-1, 0] )
  var colormap = d3.scaleLinear().domain(d3.extent(data.content)).range(["white","black"])
  var dx = Math.abs(x2(2)-x2(1))
  var dy = Math.abs(y2(2)-y2(1))

  var svg = d3.select(element)
    .append("svg")
      .style("shape-rendering","crispedges")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox",`0 0 100 100`)
      .attr("data-width", data.width)
      .attr("data-height", data.height) 
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")")

  if (data.width > 0)
  {
    svg.selectAll()
      .data(data.content)
        .enter()
        .append("rect")
        .style("fill", function(d) { return colormap(d)} )
        .attr("height", dy)
        .attr("width", dx)
        .attr("x", function(d,i) { return x2(i%data.width); })
        .attr("y", function(d,i) { return y2(Math.floor(i/data.width)+1) })
  }
  else
  {
      svg.append("text")
      .style('font-family', 'Helvetica')
      .style('font-size', '.3rem')
      .style('font-weight', 'bold')
      .attr("text-anchor", "middle")
      .attr("x", chart.width/2)
      .attr("y", chart.height/2)
      .text("Data Not Available");
  }

  var x = d3.scaleLinear().domain( [0,2] ).range( [0, chart.width-1] )
  var y = d3.scaleLinear().domain( [freq.min, freq.max] ).range( [chart.height-1, 0] )

  var bottomAxisGenerator = fc.axisBottom(x)
    .ticks(10)
    .tickSizeOuter(0)
    .tickSizeInner(2)
    .tickFormat( function(x,i) { if (!(i%2)==0) { return }  if (x.toFixed(5).endsWith(".00000")) { return parseInt(x) } return x.toFixed(1)})
    .tickPadding(2)

  var bottomAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr('stroke-width', '0.5')
    .call(bottomAxisGenerator)

  bottomAxis.selectAll('.tick path').each(function(d,i){ if (!(i%2)==0) {  d3.select(this).attr('d','M0,0L0,1') } })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("Phase");

  var topAxisGenerator = fc.axisTop(x)
    .ticks(10)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")
    .tickPadding(5)
  
  var topAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('stroke-width', '0.5')
    .call(topAxisGenerator)

  topAxis.selectAll('.tick path').each(function(d,i){  if (!(i%2)==0) { d3.select(this).attr('d','M0,0L0,1') }})

  var leftAxisGenerator = fc.axisLeft(y2)
    .ticks(15)
    .tickSizeOuter(0)
    .tickSizeInner(2)
    .tickFormat( function(x,i) { if (i%5==0) { return x.toFixed(0) } } )
    .tickPadding(5)
  
  var leftAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('transform', 'translate(0,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  // rotate/translate all labels on left axis 
  leftAxis.selectAll("text").each(function(d,i) {  d3.select(this).attr('transform', 'translate(-5,-2.5) rotate(-90)') })
  // shorten minor ticks on left axis
  leftAxis.selectAll('.tick path').each(function(d,i){ if (i%5!=0) { d3.select(this).attr('d','M0,0L-1,0') } })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+8)
    .attr("x", -chart.height/2)
    .text("Sub-band");

  var rightAxisGenerator = fc.axisRight(y)
    .ticks(10)
    .tickSizeOuter(0)
    .tickSizeInner(2)
    .tickFormat( function(x,i) { if (i%2==0) { return x.toFixed(0) } } )
    .tickPadding(5)

  var rightAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr('stroke-width','.5')
    .call(rightAxisGenerator)

  // rotate/translate all labels on right axis 
  rightAxis.selectAll("text").each(function(d,i) {  d3.select(this).attr('transform', 'translate(5,5) rotate(-90)') })
  // shorten minor ticks on right axis
  rightAxis.selectAll('.tick path').each(function(d,i){ if (i%2==1) { d3.select(this).attr('d','M0,0L1,0') } })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", 78)
    .attr("x", -chart.height/2)
    .text("Frequency (MHz)");
}

function getAvg(grades) {
  if (grades.length == 0) { return 0; }
  var total = 0;
  for(var i = 0; i < grades.length; i++) {
      total += grades[i];
  }
  return total / grades.length;

}

function getStandardDeviation(numbersArr) {
  // CALCULATE AVERAGE
  var total = 0;
  for(var key in numbersArr) 
     total += numbersArr[key];
  var meanVal = total / numbersArr.length;
  // CALCULATE AVERAGE

  // CALCULATE STANDARD DEVIATION
  var SDprep = 0;
  for(var key in numbersArr) 
    //SDprep += Math.pow((parseFloat(numbersArr[key]) - meanVal),2);
    SDprep += (numbersArr[key] - meanVal)**2
  var SDresult = Math.sqrt(SDprep/(numbersArr.length-1));
  // CALCULATE STANDARD DEVIATION

  return SDresult;       
}


function psr_dmcurve_plot(element, lowdm, highdm, rawdata)
{
  var plot   = { width: 100, height: 100 }
  var margin = { top: 43, right:4, bottom: 16, left: 16 };
  var chart  = { width: plot.width - margin.right - margin.left, height: plot.height - margin.top - margin.bottom }

  var data = { width: rawdata.length, height: 1, content: rawdata }
  var minRedChi2, maxRedChi2;

  [ minRedChi2,  maxRedChi2 ] = d3.extent(data.content)

  maxRedChi2 += maxRedChi2 * .10;

  if (minRedChi2 > 0) 
    minRedChi2 = 0;
  else
    minRedChi2  = Math.floor(minRedChi2)

  var x2 = d3.scaleLinear().domain( [0, data.width-1] ).range( [0, chart.width-1] )
  var y2 = d3.scaleLinear().domain(  [minRedChi2, maxRedChi2] ).range( [chart.height-1,0] )

  var svg = d3.select(element)
    .append("svg")
      .attr("width", "100%")
      .attr("height", "100%")
      .attr("viewBox",`0 0 100 100`)
      .attr("data-width", data.width)
      .attr("data-height", data.height) 
    .append("g")
      .attr("transform", "translate(" + margin.left + "," + margin.top + ")")

      if (data.width > 0)
      {
      
  svg.append("path")
    .datum(data.content)
    .attr("fill", "none")
    .attr("stroke", "black")
    .attr("stroke-width", '.5')
    .attr("d", d3.line()
      .x(function(d,i) { return x2(i); })
      .y(function(d) { return y2(d); })
    )
  }
  else
  {
    svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height/2)
    .text("Data Not Available");

  }
  var x = d3.scaleLinear().domain( [lowdm,highdm] ).range( [0, chart.width-1] )
  var y = d3.scaleLinear().domain( [minRedChi2, maxRedChi2] ).range( [chart.height-1,0] )
 
  if (highdm >= 10000) {
	//myTicks = [lowdm, lowdm+((highdm-lowdm)*.33),lowdm+((highdm-lowdm)*.66), highdm]
	myTicks = [lowdm+((highdm-lowdm)*.25),lowdm+((highdm-lowdm)*.5),lowdm+((highdm-lowdm)*.75)]
	myTickFormat = d3.format(".1f")
  }
  else if (highdm >= 1000) {
	//myTicks = [lowdm, lowdm+((highdm-lowdm)*.33),lowdm+((highdm-lowdm)*.66), highdm]
	myTicks = [lowdm+((highdm-lowdm)*.25),lowdm+((highdm-lowdm)*.5),lowdm+((highdm-lowdm)*.75)]
	myTickFormat = d3.format(".2f")
  }
  else if (true){
	myTicks = [lowdm+((highdm-lowdm)*.25),lowdm+((highdm-lowdm)*.5),lowdm+((highdm-lowdm)*.75)]
	myTickFormat = d3.format(".2f")
  }
  else {
	myTicks = [lowdm,lowdm+((highdm-lowdm)*.5),highdm]
	myTickFormat = d3.format(".2f")
  }
  var bottomAxisGenerator = fc.axisBottom(x)
    .tickValues(myTicks)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickPadding(5)
    .tickFormat(myTickFormat)
  
  var bottomAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("transform", "translate(0," + (chart.height-1) + ")")
    .attr('stroke-width', '0.5')
    .call(bottomAxisGenerator)

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("x", chart.width/2)
    .attr("y", chart.height + 15)
    .text("DM (pc/cm³)");
  
  var topAxisGenerator = fc.axisTop(x)
    .tickValues(myTicks)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")
    .tickPadding(5)
      
  var topAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('stroke-width', '0.5')
    .call(topAxisGenerator)
  
 // topAxis.selectAll('.tick path').each(function(d,i){  if (![0,5,10,15,20].includes(i)) { d3.select(this).attr('d','M0,0L0,1') }})

  var leftAxisGenerator = fc.axisLeft(y)
      .ticks(3)
      .tickSizeOuter(0)
      .tickSizeInner(-2)
      .tickPadding(5)
      //.tickFormat( function(x,i) { if (x.toFixed(5).endsWith(".00000")) { return parseInt(x) } return x.toFixed(1)})
  
  var leftAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('transform', 'translate(0,0)')
    .attr("stroke-width", ".5")
    .call(leftAxisGenerator)

  leftAxis.selectAll("text").each(function(d,i) { d3.select(this).attr('transform', 'translate(-5,-2) rotate(-90)') })

  svg.append("text")
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr("text-anchor", "middle")
    .attr("transform", "translate(0,0) rotate(-90)")
    .attr("y", -margin.left+6)
    .attr("x", -chart.height/2)
    .text("Reduced χ²");

  var rightAxisGenerator = fc.axisRight(y)
    .ticks(3)
    .tickSizeOuter(0)
    .tickSizeInner(-2)
    .tickFormat("")
    .tickPadding(5)
  
  var rightAxis = svg.append('g')
    .style('font-family', 'Helvetica')
    .style('font-size', '.3rem')
    .style('font-weight', 'bold')
    .attr('transform', 'translate(' + (chart.width-1) + ',0)')
    .attr('stroke-width','.5')
    .call(rightAxisGenerator)

}

function skip_plot(plotid) {

  // Disable the Skip button while the request is in flight so a double-tap
  // can't record a second skip (a rapid re-click could skip the next plot the
  // grader never saw). Re-enabled once the response returns.
  var skipBtn = document.getElementById('skip');
  if (skipBtn) {
    if (skipBtn.disabled) { return; }   // already in flight — ignore re-click
    skipBtn.disabled = true;
  }

  var url = "/api/psrsearch/plots/" + plotid + "/skip";
  var xhr = new XMLHttpRequest();

  xhr.open("POST", url);
  xhr.setRequestHeader("Accept", "application/json");
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4) {
      if (skipBtn) { skipBtn.disabled = false; }
      fetch_nextplot();
    }
  }

  // HubZero CSRF: the token NAME is the per-session hash from
  // Session::getFormToken(), the value is any non-empty alphanumeric string.
  // The view template (prepfold.php / singlepulse.php) emits both as meta
  // tags. Without this the API returns 403 JINVALID_TOKEN.
  var tokenName = document.querySelector('meta[name="hz-form-token"]');
  var tokenValue = document.querySelector('meta[name="hz-form-token-value"]');
  if (tokenName && tokenValue) {
    xhr.send(encodeURIComponent(tokenName.content) + '=' + encodeURIComponent(tokenValue.content));
  } else {
    xhr.send();  // fall through; server will 403 if a token is required.
  }
}

// Parse an expected-JSON XHR safely. Returns the parsed object, or null if the
// response wasn't a successful JSON payload (e.g. an expired-session HTML
// redirect, a 403, or a 500). Callers MUST handle null rather than let
// JSON.parse throw — an unhandled throw here used to brick the grade page until
// a full reload.
function parsePlotJson(xhr) {
  if (xhr.status !== 200) { return null; }
  try { return JSON.parse(xhr.responseText); }
  catch (e) { return null; }
}

// Log a failed grade-page fetch without throwing. A common cause is an expired
// session returning the login HTML instead of JSON.
function plotAjaxError(xhr) {
  console.error('psrsearch: expected JSON but got status ' + xhr.status +
    ' — your session may have expired; please reload the page.');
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
      data = parsePlotJson(xhr);
      if (data === null) { plotAjaxError(xhr); return; }
      update_page(data);
    }
  }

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
      data = parsePlotJson(xhr);
      if (data === null) { plotAjaxError(xhr); return; }
      update_page(data);
    }
  }

  xhr.send();
}


// Generation counters: rapid next/previous can start a new fetch before the
// previous one returns. Only the most recent request's response is applied, so
// a slow older response can't overwrite the cell with data for the wrong plot.
var _gdmGen = 0;
var _pssGen = 0;

function fetch_gdm(ra, dec, dm, dmmodel) {
	var gen = ++_gdmGen;
	var url = "/api/psrsearch/gdm/compute?ra=" + ra + "&dec=" + dec + "&dm=" + dm + "&dmmodel=" + dmmodel;
	var xhr = new XMLHttpRequest();
  document.getElementById('gdm').innerHTML = '';
	xhr.open("GET", url);
	xhr.setRequestHeader("Accept", "application/json");
	xhr.setRequestHeader("Content-Type", "application/json");

	xhr.onreadystatechange = function () {

	  if (xhr.readyState === 4) {
      if (gen !== _gdmGen) { return; }   // a newer request superseded this one
      if (xhr.status !== 200 || xhr.responseText == "") { return; }
      var data;
      try { data = JSON.parse(xhr.responseText); }
      catch (e) { return; }
      if (data.code != 404)
      {
        distance = data.computed_d.value;
        maxdm = data.max_dm.value.toFixed(0);
        gdm = "max DM = " + maxdm + " pc/cm<sup>3</sup>";
        document.getElementById('gdm').innerHTML = gdm;

      }
    }
  }

	xhr.send();
}

function fetch_pss(ra, dec, radius, dm, dmtol) {

	var gen = ++_pssGen;
	var url = "/api/psrsearch/pss/search?ra=" + ra + "&dec=" + dec + "&radius=" + radius + "&dm=" + dm + "&dmtol=" + dmtol;
	var xhr = new XMLHttpRequest();

  document.getElementById('pss').innerHTML = '';

	xhr.open("GET", url);
	xhr.setRequestHeader("Accept", "application/json");
	xhr.setRequestHeader("Content-Type", "application/json");

	xhr.onreadystatechange = function () {

		if (xhr.readyState === 4) {
      if (gen !== _pssGen) { return; }   // a newer request superseded this one
			pss = '';
      if (xhr.status === 200 && xhr.responseText != "") {
        var data;
        try { data = JSON.parse(xhr.responseText); }
        catch (e) { data = null; }
        for (var key in data) {
          value = data[key];
          if (value.dec) {
            pss = pss + key + ' [' + value.dm.value + ' pc/cc]' + ' [' + value.period.value + ' ms]' + '<br>';
          }
        }
      }

      if (pss == '') { pss = 'No matches'}
    			document.getElementById('pss').innerHTML = pss;
   		}
	}

	xhr.send();
}
