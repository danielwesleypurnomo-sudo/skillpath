$(document).ready(function () {
  // Compare-selection limit: exactly two unique professions.
  var compareChecks = $('.sp-compare-check');
  function updateCompare() {
    var selected = compareChecks.filter(':checked');
    $('#compareCounter').text(selected.length);
    $('#compareSubmit').prop('disabled', selected.length !== 2);
    compareChecks.not(':checked').prop('disabled', selected.length >= 2);
  }
  compareChecks.on('change', updateCompare);
  updateCompare();

  // Search checkbox options without changing their checked state.
  $('[data-filter-options]').on('input', function () {
    var term = ($(this).val() || '').toLocaleLowerCase('id').trim();
    var options = $('#' + $(this).attr('data-filter-options')).children();
    options.each(function () { $(this).toggle($(this).text().toLocaleLowerCase('id').indexOf(term) !== -1); });
  });

  // Inline date validation for experience form; server validates independently.
  function checkExperienceDates() {
    var start = $('#expStart'), end = $('#expEnd');
    if (!start.length || !end.length) return;
    var invalid = !!(start.val() && end.val() && end.val() < start.val());
    end[0].setCustomValidity(invalid ? 'Tanggal selesai tidak boleh sebelum tanggal mulai.' : '');
  }
  $('#expStart, #expEnd').on('change input', checkExperienceDates);
  checkExperienceDates();

  // Admin source-to-skill relevance: hide and deselect unrelated choices.
  function filterResourceSkills() {
    var select = $('[data-profession-skill-selector]');
    if (!select.length) return;
    var chosen = select.val();
    $('#resourceSkillOptions [data-skill-profession]').each(function () {
      var matches = !!chosen && $(this).attr('data-skill-profession') === chosen;
      $(this).toggle(matches);
      if (!matches) $(this).find('input').prop('checked', false);
    });
  }
  $('[data-profession-skill-selector]').on('change', filterResourceSkills);
  filterResourceSkills();

  // Theme switching and persistence are handled in theme-init.js.

  // Mobile sidebar
  var overlay = $('<div class="mobile-sidebar-overlay"></div>');
  $("body").append(overlay);

  function openSidebar() {
    $("#appSidebar").addClass("mobile-open");
    overlay.addClass("show");
    $("body").css("overflow", "hidden");
  }

  function closeSidebar() {
    $("#appSidebar").removeClass("mobile-open");
    overlay.removeClass("show");
    $("body").css("overflow", "");
  }

  $("#mobileMenuToggle").click(openSidebar);
  overlay.click(closeSidebar);

  $(".sidebar a, .admin-sidebar a").click(function () {
    if ($(window).width() < 992) {
      closeSidebar();
    }
  });

  $(window).resize(function () {
    if ($(window).width() >= 992) {
      closeSidebar();
    }
  });

  // Show / hide password
  $("[data-password-toggle]").click(function () {
    var inputId = $(this).attr("data-password-toggle");
    var input = $("#" + inputId);
    var isHidden = input.attr("type") === "password";

    input.attr("type", isHidden ? "text" : "password");
    $(this).html(isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
    $(this).attr("aria-label", isHidden ? "Sembunyikan password" : "Tampilkan password");
  });

  // Password requirements on register page
  function setPasswordRule(name, valid) {
    var item = $('[data-rule="' + name + '"]');
    item.toggleClass("valid", valid);
    item.find("i").attr("class", valid ? "bi bi-check-circle-fill" : "bi bi-circle");
  }

  function updatePasswordRules() {
    var password = $("#registerPassword").val() || "";
    setPasswordRule("length", password.length >= 8);
    setPasswordRule("upper", /[A-Z]/.test(password));
    setPasswordRule("lower", /[a-z]/.test(password));
    setPasswordRule("number", /[0-9]/.test(password));
  }

  if ($("#registerPassword").length) {
    $("#registerPassword").on("input", updatePasswordRules);
    updatePasswordRules();
  }

  // Profile photo preview
  $("#profilePhoto").change(function () {
    var file = this.files[0];
    if (!file) return;

    var preview = $("#profilePhotoPreview");
    preview.attr("src", URL.createObjectURL(file));
    preview.removeClass("d-none");
    $("#profilePhotoPlaceholder").addClass("d-none");
  });
});

// V2.4 Pathy: interaksi visual ringan pada artwork. Tidak ada manipulasi pupil gambar.
$(document).ready(function () {
  // Badge notice can be closed without blocking the user's activities.
  $(document).on('click', '[data-pathy-dismiss]', function () {
    $(this).closest('.sp-pathy-badge-notice').remove();
  });
  // Skill nodes can invite attention. Respect reduced-motion CSS settings.
  var node = $('.sp-tree-node.is-unreflected');
  var pathy = $('.sp-pathy-card');
  node.on('mouseenter focusin', function () { pathy.addClass('sp-pathy-react'); })
      .on('mouseleave focusout', function () { pathy.removeClass('sp-pathy-react'); });
  // Admin-only preview. No database writes and no badge is awarded.
  $(document).on('click', '[data-pathy-demo]', function () {
    var btn=$(this), panel=$('#pathyTestPreview');
    var state=btn.attr('data-pathy-demo');
    var picture=panel.find('.sp-pathy-picture');
    var source=picture.find('source'), img=picture.find('img');
    var animated=btn.attr('data-pathy-gif'), still=btn.attr('data-pathy-static');
    source.attr('srcset',still);
    img.attr('src',animated).attr('data-pathy-gif',animated).attr('data-pathy-static',still);
    img.attr('alt','Pathy berekspresi '+btn.attr('data-pathy-label'));
    panel.attr('data-pathy-expression',state);
    panel.find('[data-pathy-preview-title]').text(btn.attr('data-pathy-label'));
    panel.find('[data-pathy-preview-message]').text(btn.attr('data-pathy-message'));
  });
});
