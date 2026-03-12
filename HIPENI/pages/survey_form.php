<?php

session_start();

if(!isset($_SESSION['user'])){
header("Location: index.php?page=login");
exit;
}

?>

<section class="survey-section">

<div class="container">

<!-- Progress -->
<div class="progress-box">
<div class="progress-text">
<span>Pertanyaan 1 dari 3</span>
<span>33%</span>
</div>

<div class="progress-bar">
<div class="progress-fill"></div>
</div>
</div>

<!-- Survey Info -->
<div class="survey-info">
<h2>Survey Pengetahuan Epilepsi</h2>
<p>Evaluasi pengetahuan perawat tentang manajemen epilepsi</p>
</div>

<!-- Form -->
<form action="submit_survey.php" method="POST" class="survey-card">

<h3>Apakah Anda pernah menangani pasien dengan kejang?</h3>

<div class="option">
<label>
<input type="radio" name="q1" value="Ya, sering">
<span>Ya, sering</span>
</label>
</div>

<div class="option">
<label>
<input type="radio" name="q1" value="Ya, kadang-kadang">
<span>Ya, kadang-kadang</span>
</label>
</div>

<div class="option">
<label>
<input type="radio" name="q1" value="Jarang">
<span>Jarang</span>
</label>
</div>

<div class="option">
<label>
<input type="radio" name="q1" value="Tidak pernah">
<span>Tidak pernah</span>
</label>
</div>

<div class="survey-navigation">

<button type="button" class="btn-outline" disabled>
Kembali
</button>

<button type="submit" class="btn-primary">
Selanjutnya
</button>

</div>

</form>

</div>

</section>
