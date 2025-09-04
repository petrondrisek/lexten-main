var PUBLIC_URL = "";

$(document).ready(function () {
    PUBLIC_URL = $("body").attr("data-public-url");
});

$("button[name=edit]").off().click(function(e){
    $('html, body').animate({
        scrollTop: $("#add").offset().top
    }, 2000);
    var content = $(this).parent().parent().find(".content").html();

    tinymce.get("tinymce").execCommand('SelectAll');
    tinymce.get("tinymce").execCommand('Delete');
    tinymce.get("tinymce").execCommand('InsertHTML', false, content);

    $("#formTopicStopEditing").removeClass("d-none");
    $("#formTopicSend").attr({"value": "postEdit"}).html("Upravit komentář");
    $("#formTopicId").attr({"value": $(this).attr("value")});
    e.preventDefault();
});

$("button#formTopicStopEditing").off().click(function(e){
    $("#formTopicStopEditing").addClass("d-none");
    tinymce.get("tinymce").execCommand('SelectAll');
    tinymce.get("tinymce").execCommand('Delete');

    $("#formTopicSend").attr({"value": "postAdd"}).html("Přidat komentář");
    $("#formTopicId").attr({"value": $("#formTopicParentOf").attr("value")});
    e.preventDefault();
});

$(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });

$(".reaction-on").off().click(function(){
    const userId = $(this).attr("data-logged-id");
    if(userId === null)
        return;

    const reactionId = $(this).attr("data-reaction-id");
    const postId = $(this).attr("data-post-id");

    $.ajax({
        url: PUBLIC_URL + "/forum/react",
        method: 'POST',
        data: {
            reactionId: reactionId,
            postId: postId
        },
        success: function(){
            // old selected
            const selected = $(`.reaction-on.selected[data-post-id=${postId}]`);
            const count = selected.attr("count");
            selected.removeClass("selected").attr("count", parseInt(count)-1);
            $(`.user-reaction[data-user-id=${userId}][data-post-id=${postId}]`).remove();
            
            console.log(selected, count);

            // new selected
            if(selected.attr("data-reaction-id") !== reactionId) {
                const newSelected = $(`.reaction-on[data-post-id=${postId}][data-reaction-id=${reactionId}]`);
                newSelected.attr("count", parseInt(newSelected.attr("count"))+1);
                newSelected.addClass("selected");
                newSelected.find("ul").append(`
                    <li class="user-reaction" data-user-id="${userId}" data-post-id="${postId}" data-reaction-id="${reactionId}">
                        <img src="${$("#login_dropdown .avatar").attr("src")}" alt="Avatar"/>
                        <span class="username">${$("#login_dropdown").text()}</span>
                    </li>
                `)
            }
        },
        error: function(){
            alert("Bohužel se nepodařilo uložit reakci. Zkuste to později.");
        }
    });
});

$("#time_modal_open").off().click(function(){
    $("#time_modal").fadeIn();
    $("body").css('overflow', 'hidden');
});

$("#session_modal_open").off().click(function(){
    $("#session_modal").fadeIn();
    $("body").css('overflow', 'hidden');
});

$(".time-modal--content .close").off().click(function(){
    $("#time_modal:visible, #session_modal:visible").fadeOut();
    $("body").css('overflow', '');
});

$("#search").off().on('input', function(){
    var searching = false;

    if($(this).val().length >= 3){
        if(searching) return;

        var searching = true;
        $.ajax({
            url: PUBLIC_URL + '/stats/search/?name='+$(this).val(),
            method: 'get',
            success: function(data){
                if(data == 0) return $("#result").html("Nenalezen žádný hráč.");
                else{
                    let d = JSON.parse(data);
                    let list = '';
                    d.forEach(user => {
                        list += `<a href="${PUBLIC_URL}/stats/${user[0]['accountId']}"><li><img src="${user[0]['avatar']}" alt="avatar"/> ${user[0]['username']}</li></a>`;
                    });

                    $("#result").html(list).fadeIn();
                }
                
                $("#result").fadeIn();
                searching = false;
            }
        });
    }else{
        $("#result").html("").fadeOut();
    }
});

$(".close_flash").off().click(function(){
    $(this).parent().fadeOut(function(){
        $(this).remove();
    });
});

$(".cookies_warning").off().click(function(){
    var d = new Date();
	d.setTime(d.getTime() + (365*24*60*60*1000));
	document.cookie = "cookies_warning=1; expires="+d.toUTCString()+"; path=/";
});
