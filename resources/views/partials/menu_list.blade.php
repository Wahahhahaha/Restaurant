<?php foreach ($ban as $key): ?>
 <div class="row menu-row align-items-center py-2"
                   data-menuname="<?= strtolower(htmlspecialchars($key->menuname)) ?>"
                   style="border-bottom: 1px solid #f0f0f0;">
                <div class="col" style="font-weight: 600; font-size: 15px;">
                  <label class="form-label"><?= htmlspecialchars($key->menuname) ?></label>
                </div>
                <div class="col-auto" style="width: 120px; color: #777; font-size: 14px;">
                  Rp <?= number_format($key->price, 0, ',', '.') ?>
                </div>
                <div class="col-auto" style="width: 150px;">
                  <input type="number"
                         name="prices[<?= $key->menuid ?>]"
                         data-menuid="<?= $key->menuid ?>"
                         class="form-control"
                         min="0"
                         style="border-radius: 6px; border: 1px solid #ccc; padding: 6px 10px; font-size: 14px; height: auto; background-image: none;"
                         oninvalid="this.setCustomValidity('Please enter a valid promo price')"
                         oninput="this.setCustomValidity('')"
                         >
                </div>
              </div>
<?php endforeach; ?>
