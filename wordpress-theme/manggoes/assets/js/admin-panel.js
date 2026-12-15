/**
 * Manggoes Dedicated WP Admin Panel Behavior
 * Handles tabs, WordPress Media Library picker, and repeatable cards (Varieties, Testimonials, FAQs).
 */
(function () {
  'use strict';

  function initManggoesAdmin() {
    var root = document.getElementById('mg-admin-app');
    if (!root) return;

    var config = window.manggoesAdminConfig || {};

    // 1. Tab Switching (preserves active tab across saves via hidden input & URL query)
    var tabButtons = root.querySelectorAll('.mg-admin-tab');
    var tabPanels = root.querySelectorAll('.mg-admin-panel');
    var activeTabInput = document.getElementById('mg-active-tab-input');

    function activateTab(tabId) {
      var found = false;
      tabButtons.forEach(function (btn) {
        var isMatch = btn.getAttribute('data-tab') === tabId;
        btn.classList.toggle('is-active', isMatch);
        btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        if (isMatch) found = true;
      });
      if (!found && tabButtons.length) {
        tabId = tabButtons[0].getAttribute('data-tab');
        tabButtons[0].classList.add('is-active');
        tabButtons[0].setAttribute('aria-selected', 'true');
      }
      tabPanels.forEach(function (panel) {
        panel.classList.toggle('is-active', panel.getAttribute('data-panel') === tabId);
      });
      if (activeTabInput) {
        activeTabInput.value = tabId;
      }
    }

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tabId = btn.getAttribute('data-tab');
        activateTab(tabId);
        if (window.history && window.history.replaceState) {
          var url = new URL(window.location.href);
          url.searchParams.set('tab', tabId);
          window.history.replaceState(null, '', url.toString());
        }
      });
    });

    if (activeTabInput && activeTabInput.value) {
      activateTab(activeTabInput.value);
    }

    // 2. Native WordPress Media Library Picker (delegated)
    root.addEventListener('click', function (e) {
      var pickBtn = e.target.closest('.mg-pick-media');
      if (!pickBtn) return;
      e.preventDefault();

      if (typeof wp === 'undefined' || !wp.media) {
        return;
      }

      var mediaBox = pickBtn.closest('.mg-media-box');
      if (!mediaBox) return;

      var input = mediaBox.querySelector('.mg-media-input');
      var preview = mediaBox.querySelector('.mg-media-preview');

      var frame = wp.media({
        title: config.mediaTitle || 'Pilih Foto Manggoes',
        button: { text: config.mediaButton || 'Gunakan Foto Ini' },
        library: { type: 'image' },
        multiple: false
      });

      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        if (!attachment || !attachment.url) return;
        if (input) input.value = attachment.url;
        if (preview) preview.src = attachment.url;
      });

      frame.open();
    });

    // Reset individual photo back to default
    root.addEventListener('click', function (e) {
      var resetBtn = e.target.closest('.mg-reset-media');
      if (!resetBtn) return;
      e.preventDefault();

      var mediaBox = resetBtn.closest('.mg-media-box');
      if (!mediaBox) return;

      var input = mediaBox.querySelector('.mg-media-input');
      var preview = mediaBox.querySelector('.mg-media-preview');
      var defaultPath = resetBtn.getAttribute('data-default-path') || '';
      var defaultPreview = resetBtn.getAttribute('data-default-preview') || '';

      if (input) input.value = defaultPath;
      if (preview && defaultPreview) preview.src = defaultPreview;
    });

    // 3. Reindex Repeater Array Keys Cleanly After Add / Remove / Reorder
    function reindexList(listEl, prefix) {
      if (!listEl) return;
      var items = listEl.querySelectorAll(':scope > .mg-item-card');
      items.forEach(function (card, idx) {
        var numberEl = card.querySelector('.mg-item-index');
        if (numberEl) numberEl.textContent = '#' + (idx + 1);

        var fields = card.querySelectorAll('[name]');
        fields.forEach(function (field) {
          var name = field.getAttribute('name');
          if (!name) return;
          var regex = new RegExp('^' + prefix + '\\[\\d+\\]');
          field.setAttribute('name', name.replace(regex, prefix + '[' + idx + ']'));
        });
      });
    }

    // Toggle visible status visual styling on variety cards
    root.addEventListener('change', function (e) {
      var toggle = e.target.closest('.mg-variety-visible-toggle');
      if (!toggle) return;
      var card = toggle.closest('.mg-item-card');
      if (!card) return;
      var badge = card.querySelector('.mg-badge-status');
      card.classList.toggle('is-hidden-variety', !toggle.checked);
      if (badge) {
        badge.textContent = toggle.checked ? 'Tampil di Web' : 'Disembunyikan (Stok Kosong)';
      }
    });

    // Live-update card title preview when editing name/question
    root.addEventListener('input', function (e) {
      var titleInput = e.target.closest('.mg-live-card-title');
      if (!titleInput) return;
      var card = titleInput.closest('.mg-item-card');
      if (!card) return;
      var label = card.querySelector('.mg-item-title-preview');
      if (label) {
        label.textContent = titleInput.value.trim() || 'Item Baru';
      }
    });

    // Move Up / Move Down / Remove Item Controls
    root.addEventListener('click', function (e) {
      var moveUp = e.target.closest('.mg-move-up');
      var moveDown = e.target.closest('.mg-move-down');
      var removeBtn = e.target.closest('.mg-remove-item');

      if (!moveUp && !moveDown && !removeBtn) return;
      e.preventDefault();

      var card = e.target.closest('.mg-item-card');
      var list = card ? card.parentElement : null;
      if (!card || !list) return;

      var prefix = list.getAttribute('data-prefix');

      if (moveUp && card.previousElementSibling) {
        list.insertBefore(card, card.previousElementSibling);
        reindexList(list, prefix);
      } else if (moveDown && card.nextElementSibling) {
        list.insertBefore(card.nextElementSibling, card);
        reindexList(list, prefix);
      } else if (removeBtn) {
        if (list.querySelectorAll(':scope > .mg-item-card').length <= 1) {
          window.alert('Minimal harus ada 1 item yang tersisa.');
          return;
        }
        if (window.confirm('Hapus item ini?')) {
          card.remove();
          reindexList(list, prefix);
        }
      }
    });

    // 4. Add New Item Buttons from <template> Elements
    function wireAddButton(btnId, listId, templateId, prefix) {
      var btn = document.getElementById(btnId);
      var list = document.getElementById(listId);
      var tpl = document.getElementById(templateId);
      if (!btn || !list || !tpl) return;

      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var nextIdx = list.querySelectorAll(':scope > .mg-item-card').length;
        var html = tpl.innerHTML.replace(/__INDEX__/g, String(nextIdx));
        var wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        var newCard = wrapper.firstElementChild;
        if (newCard) {
          list.appendChild(newCard);
          reindexList(list, prefix);
          newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
          var firstInput = newCard.querySelector('input[type="text"], textarea');
          if (firstInput) firstInput.focus();
        }
      });
    }

    wireAddButton('mg-add-variety', 'mg-varieties-list', 'mg-tpl-variety', 'varieties');
    wireAddButton('mg-add-testimonial', 'mg-testimonials-list', 'mg-tpl-testimonial', 'testimonials');
    wireAddButton('mg-add-faq', 'mg-faqs-list', 'mg-tpl-faq', 'faqs');

    // Confirm before Reset All Defaults
    var resetForm = document.getElementById('mg-reset-form');
    if (resetForm) {
      resetForm.addEventListener('submit', function (e) {
        if (!window.confirm('Kembalikan SEMUA harga, foto, testimoni, FAQ, dan kontak ke pengaturan awal Manggoes?')) {
          e.preventDefault();
        }
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initManggoesAdmin);
  } else {
    initManggoesAdmin();
  }
})();
