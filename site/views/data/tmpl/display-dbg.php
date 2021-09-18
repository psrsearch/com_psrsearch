<?php
$this->js("d3.min.js");
?>

<div id='my_dataviz'>
</div>

<script>

my = d3.json("/api/psrsearch/survey/ao327/57865/J164000+223/1/TvP?hm=1", function(error, data) {
    console.warn("HELLO");
});

console.log(my);

</script>
