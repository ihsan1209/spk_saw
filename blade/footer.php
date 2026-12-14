<!-- JS -->
<script src="../tools/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    const btn = document.getElementById("toggleSidebar");

    if(btn){

        btn.addEventListener("click", function(){

            document.getElementById("sidebar").classList.toggle("hide");

            document.querySelector(".main-content").classList.toggle("full");

        });

    }

});
</script>

</body>
</html>