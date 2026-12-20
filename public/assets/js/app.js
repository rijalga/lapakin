/**
 * Lapakin.com - Core Interactive JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileMenu();
  initAddToCartButtons();
  initGpsLocation();
  initShareButtons();
  initCartTableActions();
});

// Toast notification helper
window.showToast = function(message, type = 'success') {
  const existing = document.getElementById('lapakin-toast');
  if (existing) existing.remove();

  const toast = document.createElement('div');
  toast.id = 'lapakin-toast';
  toast.style.cssText = `
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: ${type === 'success' ? '#059669' : '#dc2626'};
    color: #ffffff;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 8px;
    animation: toastSlideUp 0.3s ease;
  `;
  toast.innerHTML = `<span>${message}</span>`;
  document.body.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 0.4s';
    setTimeout(() => toast.remove(), 400);
  }, 3000);
};

// Mobile menu toggle
function initMobileMenu() {
  const toggleBtn = document.querySelector('.btn-mobile-menu');
  const header = document.querySelector('.site-header');
  if (toggleBtn && header) {
    toggleBtn.addEventListener('click', () => {
      header.classList.toggle('mobile-menu-active');
    });
  }
}

// Add to Cart handling via AJAX
function initAddToCartButtons() {
  document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const productId = btn.dataset.productId;
      const qtyInput = document.getElementById(`qty-${productId}`);
      const quantity = qtyInput ? parseInt(qtyInput.value) || 1 : 1;

      btn.disabled = true;
      const origText = btn.innerHTML;
      btn.innerHTML = '<span>Menambahkan...</span>';

      try {
        const res = await fetch(`${window.LAPAKIN_BASE_URL || ''}/api/cart.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'add',
            product_id: productId,
            quantity: quantity
          })
        });
        const data = await res.json();

        if (data.success) {
          updateCartBadge(data.total_items_count);
          window.showToast(data.message || 'Produk ditambahkan ke keranjang!');
        } else if (data.is_store_conflict) {
          showStoreConflictModal(data);
        } else {
          window.showToast(data.error || 'Gagal menambahkan produk.', 'error');
        }
      } catch (err) {
        console.error('Error add to cart:', err);
        window.showToast('Gagal terhubung ke server.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = origText;
      }
    });
  });
}

// Update Cart Badge counter
function updateCartBadge(count) {
  const badges = document.querySelectorAll('.cart-badge');
  badges.forEach(b => {
    b.textContent = count;
    b.style.display = count > 0 ? 'flex' : 'none';
  });
}

// Show Store Conflict Modal
function showStoreConflictModal(data) {
  let modal = document.getElementById('store-conflict-modal');
  if (!modal) {
    modal = document.createElement('div');
    modal.id = 'store-conflict-modal';
    modal.className = 'modal-overlay';
    document.body.appendChild(modal);
  }

  modal.innerHTML = `
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">Ganti Toko Belanja?</h3>
        <button type="button" class="modal-close-btn" onclick="closeStoreConflictModal()">&times;</button>
      </div>
      <div class="modal-body">
        <p style="margin-bottom: 12px; color: #475569;">
          Keranjang belanja Anda saat ini berisi produk dari <strong>${data.current_store_name}</strong>.
        </p>
        <p style="color: #475569;">
          Satu keranjang hanya dapat memproses pesanan untuk satu toko. Ingin mengosongkan keranjang sebelumnya dan mulai berbelanja di <strong>${data.new_store_name}</strong>?
        </p>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeStoreConflictModal()">Batal</button>
        <button type="button" class="btn btn-primary" id="btn-confirm-switch-store">Ganti Toko & Masukkan Produk</button>
      </div>
    </div>
  `;

  modal.classList.add('active');

  document.getElementById('btn-confirm-switch-store').addEventListener('click', async () => {
    try {
      const res = await fetch(`${window.LAPAKIN_BASE_URL || ''}/api/cart.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'reset_and_add',
          product_id: data.product_id,
          quantity: data.quantity
        })
      });
      const resData = await res.json();
      if (resData.success) {
        updateCartBadge(resData.total_items_count);
        closeStoreConflictModal();
        window.showToast('Keranjang diperbarui untuk toko baru!');
      } else {
        window.showToast(resData.error || 'Gagal mengubah toko.', 'error');
      }
    } catch (err) {
      console.error(err);
      window.showToast('Terjadi kesalahan.', 'error');
    }
  });
}

window.closeStoreConflictModal = function() {
  const modal = document.getElementById('store-conflict-modal');
  if (modal) modal.classList.remove('active');
};

// Cart Table interactivity (Qty update & remove)
function initCartTableActions() {
  document.querySelectorAll('.cart-qty-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const productId = btn.dataset.productId;
      const input = document.getElementById(`cart-qty-${productId}`);
      if (!input) return;

      let currentQty = parseInt(input.value) || 1;
      const delta = parseInt(btn.dataset.delta) || 0;
      let newQty = currentQty + delta;

      if (newQty < 1) newQty = 1;

      input.value = newQty;
      await updateCartItemQuantity(productId, newQty);
    });
  });

  document.querySelectorAll('.cart-remove-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const productId = btn.dataset.productId;
      const name = btn.dataset.productName || 'produk ini';

      if (confirm(`Hapus ${name} dari keranjang?`)) {
        await removeCartItem(productId);
      }
    });
  });
}

async function updateCartItemQuantity(productId, quantity) {
  try {
    const res = await fetch(`${window.LAPAKIN_BASE_URL || ''}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'update', product_id: productId, quantity: quantity })
    });
    const data = await res.json();
    if (data.success) {
      updateCartBadge(data.total_items_count);
      location.reload(); // Refresh to recalculate server subtotal cleanly
    } else {
      window.showToast(data.error || 'Gagal mengubah kuantitas.', 'error');
    }
  } catch (err) {
    console.error(err);
  }
}

async function removeCartItem(productId) {
  try {
    const res = await fetch(`${window.LAPAKIN_BASE_URL || ''}/api/cart.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'remove', product_id: productId })
    });
    const data = await res.json();
    if (data.success) {
      updateCartBadge(data.total_items_count);
      location.reload();
    }
  } catch (err) {
    console.error(err);
  }
}

// GPS Geolocation feature
function initGpsLocation() {
  const gpsBtn = document.getElementById('btn-get-gps');
  if (!gpsBtn) return;

  gpsBtn.addEventListener('click', () => {
    if (!navigator.geolocation) {
      alert('Browser Anda tidak mendukung deteksi lokasi GPS.');
      return;
    }

    gpsBtn.disabled = true;
    gpsBtn.innerHTML = '<span>Mendeteksi Lokasi...</span>';

    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const latInput = document.getElementById('filter_user_lat');
        const lngInput = document.getElementById('filter_user_lng');
        const form = document.getElementById('search-directory-form');

        if (latInput && lngInput && form) {
          latInput.value = pos.coords.latitude;
          lngInput.value = pos.coords.longitude;
          gpsBtn.innerHTML = '<span>Lokasi Terpasang! Mengurutkan...</span>';
          form.submit();
        }
      },
      (err) => {
        gpsBtn.disabled = false;
        gpsBtn.innerHTML = '<span>Gunakan Lokasi Saya (GPS)</span>';
        alert('Tidak dapat mendeteksi lokasi atau izin ditolak. Anda tetap dapat mencari berdasarkan wilayah dropdown di atas.');
      },
      { timeout: 10000, enableHighAccuracy: true }
    );
  });
}

// Share Store button
function initShareButtons() {
  document.querySelectorAll('.btn-share-store').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const title = btn.dataset.title || document.title;
      const url = btn.dataset.url || window.location.href;

      if (navigator.share) {
        try {
          await navigator.share({
            title: title,
            text: `Kunjungi ${title} di Lapakin.com:`,
            url: url
          });
        } catch (err) {
          // User cancelled
        }
      } else {
        // Fallback: Copy to clipboard
        navigator.clipboard.writeText(url).then(() => {
          window.showToast('Tautan toko berhasil disalin ke clipboard!');
        }).catch(() => {
          prompt('Salin tautan toko ini:', url);
        });
      }
    });
  });
}
