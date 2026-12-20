/**
 * Lapakin.com - Region Dependent Dropdown Handler
 * Manages Provinsi -> Kabupaten/Kota -> Kecamatan -> Kelurahan/Desa
 */

class RegionSelector {
  constructor(options) {
    this.provinceSelect = document.getElementById(options.provinceId || 'province_id');
    this.regencySelect = document.getElementById(options.regencyId || 'regency_id');
    this.districtSelect = document.getElementById(options.districtId || 'district_id');
    this.villageSelect = document.getElementById(options.villageId || 'village_id');
    this.postalCodeInput = document.getElementById(options.postalCodeId || 'postal_code');
    
    this.apiBase = options.apiBase || '/api/regions.php';

    this.selectedProvince = options.selectedProvince || '';
    this.selectedRegency = options.selectedRegency || '';
    this.selectedDistrict = options.selectedDistrict || '';
    this.selectedVillage = options.selectedVillage || '';

    if (this.provinceSelect) {
      this.init();
    }
  }

  async init() {
    this.bindEvents();
    
    // If provinces are empty in HTML, fetch them
    if (this.provinceSelect.options.length <= 1) {
      await this.loadProvinces();
    }

    // If pre-selected values exist (e.g. edit profile or search persistence)
    if (this.selectedProvince) {
      this.provinceSelect.value = this.selectedProvince;
      await this.loadRegencies(this.selectedProvince, this.selectedRegency);

      if (this.selectedRegency) {
        await this.loadDistricts(this.selectedRegency, this.selectedDistrict);

        if (this.selectedDistrict && this.villageSelect) {
          await this.loadVillages(this.selectedDistrict, this.selectedVillage);
        }
      }
    }
  }

  bindEvents() {
    // Province Change
    this.provinceSelect.addEventListener('change', async (e) => {
      const provId = e.target.value;
      this.resetSelect(this.regencySelect, 'Pilih Kabupaten/Kota');
      this.resetSelect(this.districtSelect, 'Pilih Kecamatan');
      if (this.villageSelect) this.resetSelect(this.villageSelect, 'Pilih Kelurahan/Desa');

      if (provId) {
        await this.loadRegencies(provId);
      }
    });

    // Regency Change
    if (this.regencySelect) {
      this.regencySelect.addEventListener('change', async (e) => {
        const regId = e.target.value;
        this.resetSelect(this.districtSelect, 'Pilih Kecamatan');
        if (this.villageSelect) this.resetSelect(this.villageSelect, 'Pilih Kelurahan/Desa');

        if (regId) {
          await this.loadDistricts(regId);
        }
      });
    }

    // District Change
    if (this.districtSelect && this.villageSelect) {
      this.districtSelect.addEventListener('change', async (e) => {
        const distId = e.target.value;
        this.resetSelect(this.villageSelect, 'Pilih Kelurahan/Desa');

        if (distId) {
          await this.loadVillages(distId);
        }
      });
    }

    // Village Change (auto-fill postal code if available)
    if (this.villageSelect && this.postalCodeInput) {
      this.villageSelect.addEventListener('change', (e) => {
        const opt = e.target.selectedOptions[0];
        if (opt && opt.dataset.postalCode && !this.postalCodeInput.value) {
          this.postalCodeInput.value = opt.dataset.postalCode;
        }
      });
    }
  }

  resetSelect(selectElement, placeholder) {
    if (!selectElement) return;
    selectElement.innerHTML = `<option value="">-- ${placeholder} --</option>`;
    selectElement.disabled = true;
  }

  async loadProvinces() {
    try {
      const res = await fetch(`${this.apiBase}?action=provinces`);
      const json = await res.json();
      if (json.success) {
        let html = '<option value="">-- Pilih Provinsi --</option>';
        json.data.forEach(p => {
          html += `<option value="${p.id}">${p.name}</option>`;
        });
        this.provinceSelect.innerHTML = html;
        this.provinceSelect.disabled = false;
      }
    } catch (err) {
      console.error('Gagal memuat provinsi:', err);
    }
  }

  async loadRegencies(provinceId, selectedId = '') {
    if (!this.regencySelect) return;
    this.regencySelect.disabled = true;
    this.regencySelect.innerHTML = '<option value="">Memuat data Kabupaten/Kota...</option>';

    try {
      const res = await fetch(`${this.apiBase}?action=regencies&province_id=${encodeURIComponent(provinceId)}`);
      const json = await res.json();
      if (json.success) {
        let html = '<option value="">-- Pilih Kabupaten/Kota --</option>';
        json.data.forEach(r => {
          const isSel = String(r.id) === String(selectedId) ? 'selected' : '';
          html += `<option value="${r.id}" ${isSel}>${r.name}</option>`;
        });
        this.regencySelect.innerHTML = html;
        this.regencySelect.disabled = false;
      }
    } catch (err) {
      console.error('Gagal memuat regencies:', err);
      this.resetSelect(this.regencySelect, 'Gagal memuat');
    }
  }

  async loadDistricts(regencyId, selectedId = '') {
    if (!this.districtSelect) return;
    this.districtSelect.disabled = true;
    this.districtSelect.innerHTML = '<option value="">Memuat data Kecamatan...</option>';

    try {
      const res = await fetch(`${this.apiBase}?action=districts&regency_id=${encodeURIComponent(regencyId)}`);
      const json = await res.json();
      if (json.success) {
        let html = '<option value="">-- Pilih Kecamatan --</option>';
        json.data.forEach(d => {
          const isSel = String(d.id) === String(selectedId) ? 'selected' : '';
          html += `<option value="${d.id}" ${isSel}>${d.name}</option>`;
        });
        this.districtSelect.innerHTML = html;
        this.districtSelect.disabled = false;
      }
    } catch (err) {
      console.error('Gagal memuat districts:', err);
      this.resetSelect(this.districtSelect, 'Gagal memuat');
    }
  }

  async loadVillages(districtId, selectedId = '') {
    if (!this.villageSelect) return;
    this.villageSelect.disabled = true;
    this.villageSelect.innerHTML = '<option value="">Memuat data Kelurahan/Desa...</option>';

    try {
      const res = await fetch(`${this.apiBase}?action=villages&district_id=${encodeURIComponent(districtId)}`);
      const json = await res.json();
      if (json.success) {
        let html = '<option value="">-- Pilih Kelurahan/Desa --</option>';
        json.data.forEach(v => {
          const isSel = String(v.id) === String(selectedId) ? 'selected' : '';
          const postal = v.postal_code || '';
          html += `<option value="${v.id}" data-postal-code="${postal}" ${isSel}>${v.name}</option>`;
        });
        this.villageSelect.innerHTML = html;
        this.villageSelect.disabled = false;
      }
    } catch (err) {
      console.error('Gagal memuat villages:', err);
      this.resetSelect(this.villageSelect, 'Gagal memuat');
    }
  }
}

// Global initialization helper
window.initRegionSelector = function(options) {
  return new RegionSelector(options);
};
