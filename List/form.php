<!DOCTYPE html>
<html lang="ms">

<?php echo "hello"; ?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semakan Pungutan Terdahulu</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

  <aside class="tray tray-right tray290" data-tray-height="match" style="height: 795px;">

    <!-- menu quick links -->
    <div class="admin-form">

      <h4>Semakan Pungutan Terdahulu </h4>

      <em>*Untuk semakan tarikh hantar makluman pungutan sila masukkan<br><b>Emel dan No Box</b></em>

      <hr class="short">



      <h5><small>Emel (Firma)</small></h5>
      <div class="section mb15">
        <label class="field select">

          <input type="email" name="rekod_emel" id="rekod_emel" class="gui-input" placeholder="firma@pungutan.com">

        </label>
      </div>



      <h5><small>No. Box / Pintu</small></h5>

      <div class="section mb10">
        <label for="customer-id" class="field prepend-icon">
          <input type="number" name="rekod_pintu" id="rekod_pintu" class="gui-input" placeholder="Pintu">
          <label for="customer-id" class="field-icon">
            <i class="fa fa-search"></i>
          </label>
        </label>
      </div>








      <h5><small>No. Rujukan</small></h5>
      <div class="section mb15">
        <label class="field select">

          <input type="text" name="rekod_norujukan" id="rekod_norujukan" class="gui-input Caps"
            placeholder="Contoh : L000001 / S000002 ">

        </label>
      </div>












      <!--
            <div class="section mb10">
              <label for="customer-name" class="field prepend-icon">
                <input type="text" name="customer-name" id="customer-name" class="gui-input" placeholder="No. Rujukan">
                <label for="customer-name" class="field-icon">
                  <i class="fa fa-user"></i>
                </label>
              </label>
            </div>
            <div class="section mb25">
              <label for="customer-email" class="field prepend-icon">
                <input type="text" name="customer-email" id="customer-email" class="gui-input" placeholder="Emel Firma">
                <label for="customer-email" class="field-icon">
                  <i class="fa fa-envelope-o"></i>
                </label>
              </label>
            </div>
-->


      <h5><small>Nama Firma</small></h5>
      <div class="section mb15">
        <label class="field select">

          <input type="text" name="rekod_namafirma" id="rekod_namafirma" class="gui-input"
            placeholder="Contoh : Tan / Hong / Rosenida">

        </label>
      </div>






      <div class="section row">
        <h5><small>Tarikh Isihan Awal</small></h5>
        <div class="col-md-6">
          <label for="date1" class="field prepend-icon">
            <input type="date" name="date1" id="date1" class="gui-input datepickstart" autocomplete="off">
            <label for="date1" class="field-icon">
              <i class="fa fa-calendar"></i>
            </label>
          </label>
        </div>
        <h5><small>Tarikh Isihan Akhir</small></h5>
        <div class="col-md-6">
          <label for="date2" class="field prepend-icon">
            <input type="date" name="date2" id="date2" class="gui-input datepickstop" autocomplete="off">
            <label for="date2" class="field-icon">
              <i class="fa fa-calendar"></i>
            </label>
          </label>
        </div>
      </div>





      <!--
            <h5><small>Search Company</small></h5>
            <div class="section mb15">
              <label class="field select">
                <select id="customer-company" name="customer-company">
                  <option value="0" selected="selected">Filter by Company</option>
                  <option value="1">Apple</option>
                  <option value="2">Sony</option>
                  <option value="3">Envato</option>
                  <option value="4">Microsoft</option>
                  <option value="5">Google</option>
                </select>
                <i class="arrow double"></i>
              </label>
            </div>
-->

      <!--
            <h5><small>Registration Date</small></h5>
            <div class="section row">
              <div class="col-md-6">
                <label for="date1" class="field prepend-icon">
                  <input type="text" name="date1" id="date1" class="gui-input" placeholder="01/01/14">
                  <label for="date1" class="field-icon">
                    <i class="fa fa-calendar"></i>
                  </label>
                </label>
              </div>
              <div class="col-md-6">
                <label for="date2" class="field prepend-icon">
                  <input type="text" name="date2" id="date2" class="gui-input" placeholder="06/01/15">
                  <label for="date2" class="field-icon">
                    <i class="fa fa-calendar"></i>
                  </label>
                </label>
              </div>
            </div>

            <hr class="short">
-->

      <div class="section">
        <button class="btn btn-success btn-sm ph35" type="button" id="carirekod">Semak Rekod</button>
        &nbsp;&nbsp;&nbsp;<a href="#" id="btnReset">Reset</a>

        <!--
                <label class="field option ml15">
                  <input type="checkbox" name="info">
                  <span class="checkbox"></span>
                  <span class="text-muted">Save Search</span>
                </label>
-->
      </div>

    </div>

  </aside>

  <!-- Results Container -->
  <div id="carian_table"></div>

  <script src="script.js"></script>

</body>

</html>