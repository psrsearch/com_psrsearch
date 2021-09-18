<?php

include_once Component::path('com_psrsearch') . DS . 'models' . DS . 'Plot.php';

use \Components\Psrsearch\Models;

$o = Models\Plot::getPlot(10);
var_dump($o);
?>

<style>

.psr-page {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: row;
}

.psr-login {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 30%;
    margin-top: 5%;
    margin-left: 5%;
}

.psr-signup {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 20%;
    margin-top: 5%;
    margin-left: 5%;
}

.psr-pulsar {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 50%;
}



</style>
<section class="psr-page">

<div class="psr-login">
	<div>Log in</div>
	<div>Username</div>
	<div><textarea></textarea></div>
	<div>Password</div>
	<div>Forgot your password?</div>
	<div><textarea></textarea></div>
	<div>Log in</div>
	<div>or sign in with</div>
	<div>ORCID</div>
</div>

<div class="psr-signup">
	<div>Don't have an account</div>
	<div>Sign up to join the Pulsar Search Collabortory Database</div>
	<div>Sign up as:</div>
	<div>Student</div>
	<div>Teacher</div>
	<div>Astronomer</div>
	<div>Mentor</div>
</div>

<div class="psr-pulsar">
	<div><img></img></div>
</div>

</section>


