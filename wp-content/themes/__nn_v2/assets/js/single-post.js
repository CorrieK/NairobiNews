var pc = 1;

$(document).ready(function () {
    post_order = formatCollection(post_order);
    post_details = formatCollection(post_details);

    function formatCollection(objCollection) {
        var items = {};
        var i = 0;
        for (var index in objCollection) {
            items[i] = objCollection[index];
            i++;
        }
        return items;
    }

    function set_first_url() {
        $("body").append($("<input>").attr("type", "hidden").attr("id", "url-identifier").attr("data-url", post_order[pc]));
    }
    set_first_url();

    function set_next_url(position) {
        if (pc >= Object.keys(post_order).length) {
            console.log("no posts left");
            remove_url_identifier();
            return false;
        }
        else {
            $("body").find("#url-identifier").detach();
            $("body").append($("<input>").attr("type", "hidden").attr("id", "url-identifier").attr("data-url", post_order[position]));
        }
    }

    function append_next_article(article) {
        $("div#entries").append(article);
    }

    function remove_url_identifier() {
        $("body").find("#url-identifier").detach();
    }

    function crawl_url(url) {
        $.ajax({
            type: "GET",
            url: url,
            success: function (data) {
                var article = $(data).find("div#entries article.article");
                append_next_article(article);
                pc++;
                set_next_url(pc);          
            },
            failure: function (errMsg) {
                alert("Oooooppps. Something happened. Don't tell my boss !");
                return false;
            }
        });
    }

    $(document).scroll(function (e) {
        if (processing)
            return false;
        if ($(window).scrollTop() >= ($(document).height() - $(window).height())) {
            processing = true;
            var next_url = $("body").find("#url-identifier").data("url");
            if (typeof next_url === "undefined")
                return false;
            crawl_url(next_url);

            unique = [];
            processing = false;
        }
    }); 
});