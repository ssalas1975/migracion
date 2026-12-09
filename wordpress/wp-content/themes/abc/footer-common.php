<footer role="contentinfo">


<?php

	echo get_footer_copy();

?>

</footer>
</div><!--end id=page-->

<?php wp_footer(); ?>

<script   src="https://code.jquery.com/jquery-3.1.0.min.js"   integrity="sha256-cCueBR6CsyA4/9szpPfrX3s49M9vUU5BgtiJj06wt/s="   crossorigin="anonymous"></script>
<script type="text/javascript">
jQuery(document).ready(function() {




    jQuery(".IndiqueCual").hide();
    jQuery("select.frecuencia").hide();


    jQuery("input[name='leootro[]']").change(function() {
        if(jQuery(this).is(":checked")) {
    jQuery(".IndiqueCual").show();
    jQuery("select.frecuencia").show();
        }else{
                jQuery(".IndiqueCual").hide();
    jQuery("select.frecuencia").hide();

        }

    });


  jQuery('li.responsive  > a').click(function(e){
    e.preventDefault();
    jQuery("ul#menu-principal").addClass('abierto');
});

jQuery('ul#menu-principal').mouseleave(function(){
    jQuery(this).removeClass('abierto');
});



});

//console.log('eventos');
var expanded;
var expanded2;
var expanded3;
var expanded4;

var checkboxes;
var checkboxes2;
var checkboxes3;
var checkboxes4;

var selectevento;
var selectevento2;
var selectevento3;
var selectevento4;

function showCheckboxes() {
	if (!expanded) {
		checkboxes.style.display = "block";
		expanded = true;
	} else {
		checkboxes.style.display = "none";
		expanded = false;
    }
}

function showCheckboxes2() {
    if (!expanded2) {
		checkboxes2.style.display = "block";
		expanded2 = true;
	} else {
		checkboxes2.style.display = "none";
		expanded2 = false;
    }
}

function showCheckboxes3() {
    if (!expanded3) {
		checkboxes3.style.display = "block";
		expanded3 = true;
	} else {
		checkboxes3.style.display = "none";
		expanded3 = false;
    }
}

function showCheckboxes4() {
    if (!expanded4) {
		checkboxes4.style.display = "block";
		expanded4 = true;
	} else {
		checkboxes4.style.display = "none";
		expanded4 = false;
	}
}

window.addEventListener('load', function(){
    expanded = false;
    expanded2 = false;
    expanded3 = false;
    expanded4 = false;

    checkboxes = document.getElementById('checkboxes');
    if( checkboxes != null )
        checkboxes.style.display = "none";

    checkboxes2 = document.getElementById('checkboxes2');
    if( checkboxes2 != null )
        checkboxes2.style.display = "none";

    checkboxes3 = document.getElementById('checkboxes3');
    if( checkboxes3 != null )
        checkboxes3.style.display = "none";

    checkboxes4 = document.getElementById('checkboxes4');
    if( checkboxes4 != null )
        checkboxes4.style.display = "none";

    selectevento = document.getElementById('selectevento');
    if( selectevento != null )
        selectevento.addEventListener('click', showCheckboxes);

    selectevento2 = document.getElementById('selectevento2');
    if( selectevento2 != null )
        selectevento2.addEventListener('click', showCheckboxes2);

    selectevento3 = document.getElementById('selectevento3');
    if( selectevento3 != null )
        selectevento3.addEventListener('click', showCheckboxes3);

    selectevento4 = document.getElementById('selectevento4');
    if( selectevento4 != null )
        selectevento4.addEventListener('click', showCheckboxes4);
});

</script>

</body>
</html>
