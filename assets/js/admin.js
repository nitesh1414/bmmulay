/* ==========================================================================
   B M Mulay & Co. — CMS behaviour
   Sidebar drawer, destructive-action guards, slug helper, copy buttons,
   media drop zone and the HTML/Markdown editor with live preview.
   Plain ES5-flavoured JS: no build step, no dependencies.
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;

  /* ---------------------------- Sidebar drawer --------------------------- */
  var toggle = doc.querySelector('[data-nav-toggle]');
  if (toggle) {
    toggle.addEventListener('click', function () {
      doc.body.classList.toggle('nav-open');
    });
    doc.addEventListener('click', function (e) {
      if (!doc.body.classList.contains('nav-open')) return;
      if (e.target.closest('#sidebar') || e.target.closest('[data-nav-toggle]')) return;
      doc.body.classList.remove('nav-open');
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') doc.body.classList.remove('nav-open');
    });
  }

  /* ------------------------- Destructive actions ------------------------- */
  doc.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      var message = el.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(message)) e.preventDefault();
    });
  });

  doc.querySelectorAll('[data-confirm-link]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var message = link.getAttribute('data-confirm-link');
      if (message === '1' || message === '') message = 'Delete this permanently?';
      if (!window.confirm(message)) e.preventDefault();
    });
  });

  /* --------------------------- Copy to clipboard ------------------------- */
  doc.querySelectorAll('[data-copy]').forEach(function (button) {
    button.addEventListener('click', function () {
      var value = button.getAttribute('data-copy') || '';
      var done = function () {
        var original = button.textContent;
        button.textContent = 'Copied';
        button.classList.add('is-copied');
        setTimeout(function () {
          button.textContent = original;
          button.classList.remove('is-copied');
        }, 1400);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(value).then(done, done);
      } else {
        var tmp = doc.createElement('textarea');
        tmp.value = value;
        doc.body.appendChild(tmp);
        tmp.select();
        try { doc.execCommand('copy'); } catch (err) { /* clipboard blocked */ }
        doc.body.removeChild(tmp);
        done();
      }
    });
  });

  /* ------------------------------ Slug helper ---------------------------- */
  function slugify(value) {
    return value
      .toLowerCase()
      .replace(/['"]/g, '')
      .replace(/[^a-z0-9\s-]/g, '')
      .trim()
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  }

  doc.querySelectorAll('[data-slug-source]').forEach(function (source) {
    var form = source.closest('form') || doc;
    var target = form.querySelector('[data-slug-target]');
    if (!target) return;
    var dirty = target.value.trim() !== '';
    target.addEventListener('input', function () { dirty = target.value.trim() !== ''; });
    var fill = function () {
      if (dirty) return;
      target.value = slugify(source.value);
    };
    source.addEventListener('blur', fill);
    source.addEventListener('input', fill);
  });

  /* ------------------------------ Editor -------------------------------- */
  function escapeHtml(value) {
    return value
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  /**
   * Very small Markdown subset: headings, paragraphs, bold/italic, links,
   * lists, quotes and horizontal rules. Anything that already looks like
   * HTML is passed through untouched.
   */
  function renderMarkdown(src) {
    var blocks = src.replace(/\r\n/g, '\n').split(/\n{2,}/);
    var out = '';
    for (var i = 0; i < blocks.length; i++) {
      var block = blocks[i].trim();
      if (!block) continue;
      var heading = block.match(/^(#{1,4})\s+(.*)$/);
      if (heading) {
        var level = Math.min(heading[1].length + 1, 5);
        out += '<h' + level + '>' + inline(heading[2]) + '</h' + level + '>';
        continue;
      }
      if (/^(-{3,}|\*{3,})$/.test(block)) { out += '<hr>'; continue; }
      if (/^>\s?/.test(block)) {
        out += '<blockquote><p>' + inline(block.replace(/^>\s?/gm, '')) + '</p></blockquote>';
        continue;
      }
      if (/^([-*+]|\d+\.)\s+/.test(block)) {
        var ordered = /^\d+\.\s+/.test(block);
        var items = block.split('\n').filter(function (line) { return line.trim() !== ''; });
        out += ordered ? '<ol>' : '<ul>';
        items.forEach(function (line) {
          out += '<li>' + inline(line.replace(/^\s*([-*+]|\d+\.)\s+/, '')) + '</li>';
        });
        out += ordered ? '</ol>' : '</ul>';
        continue;
      }
      out += '<p>' + inline(block).replace(/\n/g, '<br>') + '</p>';
    }
    return out;

    function inline(text) {
      return text
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
        .replace(/(^|[^*])\*([^*]+)\*/g, '$1<em>$2</em>')
        .replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, '<a href="$2">$1</a>');
    }
  }

  function looksLikeHtml(value) {
    return /<\/?[a-z][\s\S]*>/i.test(value);
  }

  /**
   * Each editor is a form containing a textarea[data-editor] plus an optional
   * [data-preview] pane. Toolbar buttons carry data-md / data-before / data-after.
   */
  doc.querySelectorAll('form').forEach(function (form) {
    var textarea = form.querySelector('[data-editor]');
    if (!textarea) return;

    var preview = form.querySelector('[data-preview]');
    var formatField = form.querySelector('[data-format]');
    var counter = form.querySelector('[data-count]');
    var useMarkdown = function () {
      return formatField && formatField.value === 'markdown';
    };

    var render = function () {
      var value = textarea.value;
      if (counter) {
        var words = value.trim() ? value.trim().split(/\s+/).length : 0;
        counter.textContent = words + (words === 1 ? ' word' : ' words') + ' · ' +
          value.length.toLocaleString() + ' characters';
      }
      if (!preview) return;
      if (!value.trim()) {
        preview.innerHTML = '<p class="muted small">The preview appears here as you type.</p>';
        return;
      }
      var html = value;
      if (useMarkdown() || !looksLikeHtml(value)) {
        html = renderMarkdown(escapeHtml(value));
      }
      // {{asset:path}} is expanded to a real URL so the preview shows images.
      html = html.replace(/\{\{\s*asset:([^}\s]+)\s*\}\}/g, function (m, path) {
        return (window.BMM_ASSET_BASE || '/assets/') + path;
      });
      preview.innerHTML = html;
    };

    textarea.addEventListener('input', render);

    form.querySelectorAll('[data-md]').forEach(function (button) {
      button.addEventListener('click', function () {
        var start = textarea.selectionStart;
        var end = textarea.selectionEnd;
        var value = textarea.value;
        var selected = value.slice(start, end);
        var placeholder = button.getAttribute('data-placeholder') || '';
        var before = button.getAttribute('data-before') || '';
        var after = button.getAttribute('data-after') || '';
        var body = selected || placeholder;

        // Wrap as a line block when the button is a block-level tag at the
        // start of a line, otherwise splice inline at the caret.
        if (before.charAt(0) === '<' && /^<(h\d|p|ul|ol|blockquote|table|pre)/.test(before) &&
            start > 0 && value.charAt(start - 1) !== '\n') {
          before = '\n' + before;
        }

        textarea.value = value.slice(0, start) + before + body + after + value.slice(end);
        textarea.focus();
        textarea.selectionStart = start + before.length;
        textarea.selectionEnd = start + before.length + body.length;
        textarea.dispatchEvent(new Event('input'));
      });
    });

    if (formatField) formatField.addEventListener('change', render);

    // Tab indents instead of leaving the field.
    textarea.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab' || e.shiftKey) return;
      e.preventDefault();
      var start = textarea.selectionStart;
      textarea.value = textarea.value.slice(0, start) + '  ' + textarea.value.slice(textarea.selectionEnd);
      textarea.selectionStart = textarea.selectionEnd = start + 2;
    });

    // Cmd/Ctrl + S saves the form.
    form.addEventListener('keydown', function (e) {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 's') {
        e.preventDefault();
        if (form.reportValidity && !form.reportValidity()) return;
        form.submit();
      }
    });

    render();
  });

  /* --------------------------- Cover image preview ----------------------- */
  doc.querySelectorAll('[data-cover-input]').forEach(function (input) {
    var holder = doc.querySelector('[data-cover-preview]');
    if (!holder) return;
    var update = function () {
      var path = input.value.trim();
      if (!path) { holder.innerHTML = '<span class="muted small">No cover image</span>'; return; }
      var src = /^https?:\/\//i.test(path)
        ? path
        : (path.indexOf('assets/') === 0
            ? (window.BMM_ASSET_BASE || '/') + path.slice(7)
            : (window.BMM_UPLOAD_BASE || '/uploads/') + path);
      holder.innerHTML = '<img src="' + src + '" alt="">';
    };
    input.addEventListener('input', update);
    input.addEventListener('change', update);
    update();
  });

  /* ------------------------------ Autosave hint -------------------------- */
  doc.querySelectorAll('form[data-autosave-draft]').forEach(function (form) {
    var key = 'bmm-draft:' + (form.getAttribute('data-autosave-draft') || 'post');
    var area = form.querySelector('[data-editor]');
    if (!area) return;
    var saved = window.localStorage.getItem(key);
    if (saved && saved.length > 40 && !area.value.trim()) {
      area.value = saved;
      area.dispatchEvent(new Event('input'));
    }
    var timer = null;
    area.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () {
        try { window.localStorage.setItem(key, area.value); } catch (err) { /* quota */ }
      }, 900);
    });
    form.addEventListener('submit', function () {
      try { window.localStorage.removeItem(key); } catch (err) { /* ignore */ }
    });
  });

  /* --------------------------- File input labels ------------------------- */
  doc.querySelectorAll('input[type=file]').forEach(function (input) {
    var label = doc.querySelector('[data-file-label="' + input.id + '"]');
    if (!label) return;
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      label.textContent = file ? file.name + ' · ' + Math.round(file.size / 1024) + ' KB' : '';
    });
  });

  /* --------------------------- Flash auto-dismiss ------------------------ */
  doc.querySelectorAll('.alert').forEach(function (alert, index) {
    if (index > 2) return;
    setTimeout(function () {
      alert.classList.add('is-fading');
      setTimeout(function () { alert.remove(); }, 400);
    }, 7000);
  });

  /* -------------------- Unsaved-changes guard (opt-in) ------------------- */
  doc.querySelectorAll('form[data-guard-unsaved]').forEach(function (form) {
    var dirty = false;
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) {
      if (!dirty) return;
      e.preventDefault();
      e.returnValue = '';
    });
  });
})();
