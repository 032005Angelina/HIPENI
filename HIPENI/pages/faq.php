<section class="faq-section">

<div class="faq-header">
<h1>Pertanyaan Seputar Survey</h1>
<p>Temukan jawaban untuk pertanyaan umum tentang survey penelitian HIPENI</p>
</div>

<div class="faq-container">

<div class="faq-item active">
<button class="faq-question">
<span>Apakah saya bisa merekomendasikan survey ini?</span>
<span class="faq-icon">⌄</span>
</button>

<div class="faq-answer">
<p>
Ya, Anda dapat merekomendasikan survey ini kepada rekan sesama perawat,
mahasiswa keperawatan, atau akademisi yang tertarik dengan penelitian
neuroscience.
</p>
</div>
</div>

<div class="faq-item">
<button class="faq-question">
<span>Apakah data survey saya aman?</span>
<span class="faq-icon">⌄</span>
</button>

<div class="faq-answer">
<p>
Data survey dijaga kerahasiaannya dan hanya digunakan untuk kepentingan penelitian.
Informasi pribadi tidak akan dipublikasikan tanpa izin responden.
</p>
</div>
</div>

<div class="faq-item">
<button class="faq-question">
<span>Apakah saya bisa mengisi lebih dari satu survey?</span>
<span class="faq-icon">⌄</span>
</button>

<div class="faq-answer">
<p>
Ya, Anda dapat berpartisipasi dalam lebih dari satu survey selama memenuhi
kriteria responden yang ditentukan oleh penelitian tersebut.
</p>
</div>
</div>

</div>

</section>

<script>

const faqQuestions = document.querySelectorAll(".faq-question");

faqQuestions.forEach(question => {

question.addEventListener("click", () => {

const item = question.parentElement;

document.querySelectorAll(".faq-item").forEach(faq => {
if(faq !== item){
faq.classList.remove("active");
}
});

item.classList.toggle("active");

});

});

</script>