$(document).ready(function(){

    $('.btn-save-main-form').on('click', function(){
        window.onbeforeunload = null;
        if(typeof formValidate == 'function'){
            if(!formValidate()){
                return;
            }
        }
        document.getElementById('mainForm').submit();
    })
    $('.btn-save-delete-form').on('click', function(){
        if(confirm("Do you want to delete the record(s)?")){
            app.selected_bulk_action = 'delete'
            app.$nextTick(function(){
                window.onbeforeunload = null;
                document.getElementById('deleteForm').submit();
            })
        }
    })
    if(config){
        $('.nav > .nav-item.nav-dropdown .nav-link').each(function(){
            if($(this).data('section') == config.breadcrumb_section){
                $(this).addClass('active');
                $(this).parents('.nav-dropdown').addClass('open')
            }
        })
        $('.nav > .nav-item > .nav-link').each(function(){
            if($(this).data('section') == config.breadcrumb_section){
                $(this).addClass('active');
            }
        })
    }
    $('.permissions-tb .permissions-type').on('click', function(){
        var index = $(this).parent().index() + 1;
        var checkbox_list = $('.permissions-tb tr td:nth-child(' + index + ')').find('input[type="checkbox"]');
        checkOrUncheckAll(checkbox_list);
    })
    $('.permissions-tb .permissions-section').on('click', function(){
        var checkbox_list = $(this).parent().parent().find('input[type="checkbox"]');
        checkOrUncheckAll(checkbox_list);
    })

    initFormChangeDetection();

    window.onbeforeunload = function() {
        if(formHasChanges()){
            return 'Are you sure to leave this page without save?';
        }
    };

    $('.navbar-toggler').on('click', function(){
        if($('body').hasClass('sidebar-lg-show')){
            $('body').removeClass('sidebar-lg-show sidebar-show');
        }else{
            $('body').addClass('sidebar-lg-show sidebar-show');
        }
    })

    $('.nav-dropdown > a').on('click', function(){
        $(this).parent().toggleClass('open')
    })

    $('.badge-status').on('click', function(){
        var self = $(this);
        self.addClass('--loading');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'post',
            url: config.endpoints.bulk_action,
            data: {
                id: $(this).data('id'),
                action: $(this).data('is_show') == 1 ? 'offline' : 'online'
            },
            success: function(data){
                var result = data.result[0];
                self.data('is_show', result.is_show);
                self.removeClass('bg-success bg-danger bg-warning');
                if(result.is_show == 0){
                    self.addClass('bg-danger');
                    self.text('Offline');
                }else if(result.is_show == 1){
                    self.addClass('bg-success');
                    self.text('Online');
                }
            },
            complete: function(){
                self.removeClass('--loading');
            }
        })
    })

    $.validator.setDefaults({
        ignore: "",
        errorPlacement : function(error, element) {
            if($(element).attr("type") == "radio") {
                $(element).parent().parent().append(error);
            }else {
                error.insertAfter(element);
            }
        }
    });


    // user random password
    function generateRandomPassword() {
        var length = 12;
        var number = '0123456789';
        var lowercase = 'abcdefghijklmnopqrstuvwxyz';
        var uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        // var symbols = '!@#$%^&*()_+[]{}|;:,.<>?';
        var symbols = '@$!%*?&';
        var allCharacters = number + lowercase + uppercase + symbols;
        
        var password = '';
        
        // Ensure at least one number
        password += number.charAt(Math.floor(Math.random() * number.length));

        // Ensure at least one lowercase letter
        password += lowercase.charAt(Math.floor(Math.random() * lowercase.length));
        
        // Ensure at least one uppercase letter
        password += uppercase.charAt(Math.floor(Math.random() * uppercase.length));
        
        // Ensure at least one symbol
        password += symbols.charAt(Math.floor(Math.random() * symbols.length));
        
        // Fill the rest of the password length with random characters
        for (var i = password.length; i < length; i++) {
            password += allCharacters.charAt(Math.floor(Math.random() * allCharacters.length));
        }
        
        // Shuffle the password to ensure randomness
        password = password.split('').sort(function() { return 0.5 - Math.random() }).join('');
        
        return password;
    }

    $('.random-password').click(function(){
        $("input[name=new_password]").prop('type', 'text');
        $('.fa-eye').hide();
        $('.fa-eye-slash').show();
        var randomPassword = generateRandomPassword();
        $("input[name=new_password]").val(randomPassword);
        $("input[name=new_password_confirmation]").val(randomPassword);
    });
    $('.fa-eye').click(function(){
        $(this).hide();
        $('.fa-eye-slash').show();
        $("input[name=new_password]").prop('type', 'text');
    });
    $('.fa-eye-slash').click(function(){
        $(this).hide();
        $('.fa-eye').show();
        $("input[name=new_password]").prop('type', 'password');
    });

})

function getMainFormSerialize(){
    if(tinyMCE){
        tinyMCE.triggerSave();
    }
    return $('#mainForm').serialize().replace(encodeURIComponent('<p><br data-mce-bogus="1"></p>'), '');
}

function initFormChangeDetection() {
    window.initialMainFormState = getMainFormSerialize();
}
function formHasChanges() {
    return getMainFormSerialize() != window.initialMainFormState;
}
 function checkOrUncheckAll(checkbox_list){
    var checked_all = true;
    checkbox_list = checkbox_list.filter(function(value){
        return !$(this).attr('disabled')
    })
    checkbox_list.each(function(){
        if($(this).attr('checked') != 'checked'){
            checked_all = false;
        }
    })
    if(checked_all){
        checkbox_list.prop('checked', false).removeAttr('checked')
    }else{
        checkbox_list.prop('checked', true).attr('checked','checked');
    }
 }

 function formValidate(){
    if(!$('#mainForm').valid()){
        var el = $('.error').eq(0).closest('.row').length > 0 ? $('.error').eq(0).closest('.row') : $('.error').eq(0);
        var offset = el.offset().top - $('header').outerHeight() - $('.breadcrumb-button-row').outerHeight() - 10
        $('html,body').animate({
            scrollTop: offset
        })

        return false;
    }

    return true;
}