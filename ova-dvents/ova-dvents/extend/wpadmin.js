jQuery(window).load(function(){

    "use strict";

    var desc = jQuery("#header_settings");


    desc.bind("toggle_showhide",function(){
        var header_version = 	jQuery('#dvents_met_header_version :selected').val();

        if(header_version != "global" && header_version != "default"){
            jQuery("#header_settings").show();
        }else{
            jQuery("#header_settings").hide();
        }

    });
    desc.trigger("toggle_showhide");
    jQuery('#dvents_met_header_version').change(function(){
        desc.trigger("toggle_showhide");
    });

});