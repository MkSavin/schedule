$(function(){
    var is_mobile = ((/Mobile|iPhone|iPod|BlackBerry|Windows Phone/i).test(navigator.userAgent || navigator.vendor || window.opera) ? true : false);

    var ps1 = null;
    var ps2 = null;

    if (!is_mobile) {
        ps1 = new PerfectScrollbar('main', {
            wheelSpeed: 0.4,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
        ps2 = new PerfectScrollbar('.ps', {
            wheelSpeed: 0.4,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }

    (Resize = function(){
        $('header').outerWidth($(window).innerWidth() / $('body').css('zoom'));
        $('main').height(($(window).outerHeight(true)/ $('body').css('zoom') - $('footer').innerHeight() - $('header').innerHeight()) / 0.75);
        $('main').width(($(window).outerWidth(true)) * 1/0.75 / $('body').css('zoom'));
        if(ps1 != null)
            ps1.update();
        if(ps2 != null)
            ps2.update();
    })();
    $(window).resize(Resize);
    $(window).on("orientationchange", Resize);

    $(".ps__thumb-y").css({"background": "linear-gradient(to bottom, #fba6a2 0%, #fb7fa4 100%)"});
    $(".ps__thumb-x").css({"background": "linear-gradient(to right, #fba6a2 0%, #fb7fa4 100%)"});

    var shifted = false;
    $(document).on('keyup keydown', function(e){shifted = e.shiftKey});
    $('.colorbubble').hover(function(){
        const shiftSelector = $(this).data('shift-selector');
        const selector = shifted && shiftSelector ? shiftSelector : $(this).data('selector');
        const lessons = $('table td > a:not(.invisible)');
        const faded = lessons.filter(selector);
        if (!shifted) {
            faded.finish();
        }

        lessons.not(selector).fadeTo(300, 1);
        faded.fadeTo(300, .25);

        SetParallel($(this).data('weektype') != "denum");
    }, function(){
        // if(!shifted)
        // 	$('table td>div').finish();

        var week = getScheduleWeek(new Date());

        NormalizeOpacity(week);
        SetParallel(GetWeekType(week));
    });

    function getScheduleWeek(date) {
        // The week containing 1 September 2021 is a numerator week.
        const semesterStart = Date.UTC(2021, 7, 30);
        const day = Date.UTC(date.getFullYear(), date.getMonth(), date.getDate());
        return 1 + Math.floor((day - semesterStart) / (7 * 24 * 60 * 60 * 1000));
    }

    function GetWeekType(week) {
        return week % 2 !== 0;
    }

    const lessonSlots = [
        { row: 'fifth', start: 15 * 60 + 50, end: 17 * 60 + 20 },
        { row: 'sixth', start: 17 * 60 + 40, end: 19 * 60 + 10 },
        { row: 'seventh', start: 19 * 60 + 30, end: 21 * 60 }
    ];
    const weekdays = ['', 'mon', 'tue', 'wed', 'thu', 'fri', ''];

    function getCurrentLessonSelector(date, week) {
        const weekday = weekdays[date.getDay()];
        const minutes = date.getHours() * 60 + date.getMinutes();
        const slot = lessonSlots.find(({ start, end }) => minutes >= start && minutes < end);
        if (!weekday || !slot) {
            return '';
        }

        const type = GetWeekType(week) ? 'num' : 'denum';
        return 'table tr.' + slot.row + ' td.' + weekday + ' > a.' + type;
    }

    NormalizeOpacity = function(week) {
        $('.'+(GetWeekType(week)?'':'de')+'num').fadeTo(300, 1);
        $('.'+(!GetWeekType(week)?'':'de')+'num:not(.' +(GetWeekType(week)?'':'de')+'num)').fadeTo(300, .36);
    }

    SetParallel = function(weektype) {
        $('.parallel').removeClass('num_s').removeClass('denum_s');
        $('.parallel').addClass((weektype?'':'de')+'num_s');

        $('.group-marker').each(function(){
            var num = $(this).attr('group-num'), denum = $(this).attr('group-denum');
            $(this).html(weektype ? num : denum);
        });
    }

    function UpdateTime() {
        const now = new Date();
        const week = getScheduleWeek(now);
        const selector = getCurrentLessonSelector(now, week);

        $('table td > a').removeClass('blue');
        if (selector) {
            $(selector).addClass('blue');
        }

        $('.colorbubble.denum_s, .colorbubble.num_s').removeClass('blue');
        $('.colorbubble.' + (GetWeekType(week) ? '' : 'de') + 'num_s').addClass('blue');

        NormalizeOpacity(week);
        SetParallel(GetWeekType(week));
    }
    UpdateTime();
    setInterval(UpdateTime, 10000);

    $('.overlay').click(function(e) {
        if ($(e.target).parents('.modal').length || $(e.target).hasClass('modal')) {
            return;
        }
        $(this).fadeOut(200);
    });

    $(document).on('click', '.page-navigator', function(e) {
        e.preventDefault();

        var self = $(this);
        var book = self.parents('.book');
        book.find('.page:not([data-page-id="' + self.data('target') + '"])').removeClass('active');
        book.find('.page[data-page-id="' + self.data('target') + '"]').addClass('active');
    });

    $(document).on('click', '.toggle-data', function() {
        var self = $(this);
        var text = self.html();
        self.html(self.data('toggle-text'));
        self.data('toggle-text', text);
    });

    $(document).on('submit', '.js-generator-form', function(e) {
        e.preventDefault();
        var self = $(this);
        var studentName = self.find('.js-generator-form-name').val();
        Cookies.set('studentName', studentName, { expires: 365 });

        $.ajax({
            url: 'generator/generate.php',
            data: self.serialize(),
            success: function(data) {
                data = JSON.parse(data);
                var link = $('.generator-success').removeClass('d-none').find('.js-link');
                link.text(data.loadname);
                link.attr('download', data.loadname);
                link.attr('href', data.file);
            }
        });
    });

    $(document).on('click', '.js-generator-form-settings-more-toggle', function() {
        $('.js-generator-form-settings-more').toggle(300);
        $('.js-generator-form-settings-more-toggle-group').toggle();
    });

    $(document).on('click', '.js-text-toggle', function() {

        var self = $(this);

        var toggleTarget = self.find('.js-toggle-target');
        if (!toggleTarget.length) {
            toggleTarget = self;
        }

        var oldText = toggleTarget.html();
        toggleTarget.html(self.data('toggle-text'));
        self.data('toggle-text', oldText);

    });

    $(document).on('change', '.js-generator-form-discipline-select', function() {
        var self = $(this);
        var option = self.find(':selected');

        $('.js-generator-form-teacher').val(option.data('teacher'));
        $('.js-generator-form-teacher-position').val(option.data('teacher-position') || '');
        $('.js-generator-form-discipline').val(option.val());
    });

    $(document).on('click', '.js-theme-changer', function(e) {
        var body = $('body');

        var theme = body.hasClass('darktheme') ? 'dark' : body.hasClass('blacktheme') ? 'black' : 'normal';

        switch (theme) {
            case 'dark':
                theme = 'black';
                break;

            case 'normal':
                theme = 'dark';
                break;

            default:
                theme = 'normal';
                break;
        }

        body.removeClass(['darktheme', 'blacktheme', 'normaltheme']);
        body.addClass(theme + 'theme');

        Cookies.set('theme', theme, { expires: 365 });
    });
});