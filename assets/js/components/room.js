// Funzioni per la gestione delle camere (display, addebiti, BB, ecc.)
let add = {};
let displayDati = {};
let pernot = {};
let prodottiCache = null;
let cameraDettaglioCache = null;

function logOptionalAjaxError(context, xhr) {
  console.warn(`Richiesta opzionale fallita: ${context}`, {
    status: xhr?.status,
    response: xhr?.responseText
  });
}

function aggiornaTotaleMBView() {
  let total = 0;

  $('#tableMB tbody tr').each(function() {
    const rowTotalText = $(this).find('td').eq(5).text().replace(/[^\d.,]/g, '').replace(',', '.');
    total += parseFloat(rowTotalText) || 0;
  });

  const hiddenAd = parseFloat($('#idAdMB').val() || 0);
  const hiddenBb = parseFloat($('#idBBMB').val() || 0);
  if (hiddenAd || hiddenBb) {
    total = hiddenAd + hiddenBb;
  }

  $('#totaleMB .checkout-total-display').remove();
  $('#totaleMB').append(`
    <div class="checkout-total-display mt-3 text-end fw-bold fs-5">
      Totale: € ${total.toFixed(2)}
    </div>
  `);
}

function normalizeDateForInput(value) {
  if (!value) return '';

  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    return value;
  }

  if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
    const [day, month, year] = value.split('/');
    return `${year}-${month}-${day}`;
  }

  return '';
}

function convertDate(value) {
  if (!value) return '';

  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    const [year, month, day] = value.split('-');
    return `${day}/${month}/${year}`;
  }

  if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
    return value;
  }

  const parsed = new Date(value);
  if (Number.isNaN(parsed.getTime())) {
    return '';
  }

  const day = String(parsed.getDate()).padStart(2, '0');
  const month = String(parsed.getMonth() + 1).padStart(2, '0');
  const year = parsed.getFullYear();

  return `${day}/${month}/${year}`;
}

function formatCurrency(value) {
  return `€ ${Number(value || 0).toFixed(2)}`;
}

function resetCheckoutModalView() {
  $('#tableMB tbody').empty();
  $('#totaleMB').empty();
  $('#idAdMB').remove();
  $('#idBBMB').remove();
}

function fetchJson(url, data) {
  return $.ajax({
    type: "POST",
    url,
    data,
    dataType: "json"
  });
}

function renderCheckoutModalRows(addebiti, pernottamenti) {
  const tbody = $('#tableMB tbody');
  tbody.empty();

  addebiti.forEach((item) => {
    const prezzo = Number(item.prezzo || 0);
    const quantita = Number(item.quantita || 0);
    const totale = prezzo * quantita;

    tbody.append(
      `<tr>
        <td>${convertDate(item.data)}</td>
        <td>${item.reparto || ''}</td>
        <td>${item.prodotto || ''}</td>
        <td>${quantita}</td>
        <td>${formatCurrency(prezzo)}</td>
        <td>${formatCurrency(totale)}</td>
      </tr>`
    );
  });

  pernottamenti.forEach((item) => {
    const tariffa = Number(item.tariffa || 0);

    tbody.append(
      `<tr>
        <td>${convertDate(item.data)}</td>
        <td>Arrangiamento</td>
        <td>BB</td>
        <td>1</td>
        <td>${formatCurrency(tariffa)}</td>
        <td>${formatCurrency(tariffa)}</td>
      </tr>`
    );
  });
}

function renderCheckoutModalTotal(totAd, totBB) {
  $('#idAdMB').remove();
  $('#idBBMB').remove();

  $('<input/>').attr({type: "number", id:'idAdMB', name:'idAdMB', class :'clAdMB'})
    .val(Number(totAd || 0))
    .prop("readonly", true)
    .hide()
    .appendTo('#totaleMB');

  $('<input/>').attr({type: "number", id:'idBBMB', name:'idBBMB', class :'clBBMB'})
    .val(Number(totBB || 0))
    .prop("readonly", true)
    .hide()
    .appendTo('#totaleMB');

  aggiornaTotaleMBView();
}

function renderMainAddebiti(addebiti) {
  addebiti.forEach((item) => {
    const idProd = item.id;
    const prodotto = item.prodotto || '';
    const reparto = item.reparto || '';
    const data = item.data || '';
    const prezzo = Number(item.prezzo || 0);
    const quantita = Number(item.quantita || 0);
    const totale = prezzo * quantita;

    $('#tableAdd tbody').append(
      `<tr>
        <td><input type="hidden" value="${idProd}"></td>
        <td>${convertDate(data)}</td>
        <td>${reparto}</td>
        <td>${prodotto}</td>
        <td>${quantita}</td>
        <td>${formatCurrency(prezzo)}</td>
        <td>${formatCurrency(totale)}</td>
        <td><input type="checkbox" class="row-selector" data-entry-type="addebito" name="selAction[]" value="${idProd}"></td>
      </tr>`
    );
  });
}

function renderMainPernottamenti(pernottamenti) {
  pernottamenti.forEach((item) => {
    const idBB = item.id;
    const tariffa = Number(item.tariffa || 0);

    $('#tableAdd tbody').append(
      `<tr>
        <td><input type="hidden" value="${idBB}"></td>
        <td>${convertDate(item.data)}</td>
        <td>Arrangiamento</td>
        <td>BB</td>
        <td>1</td>
        <td>${formatCurrency(tariffa)}</td>
        <td>${formatCurrency(tariffa)}</td>
        <td><input type="checkbox" class="row-selector" data-entry-type="bb" value="${idBB}"></td>
      </tr>`
    );
  });
}

function renderMainTotals(totAd, totBB) {
  $('#idAd, #idBB').remove();

  $('<input/>').attr({type: "number", id:'idAd', name:'idAd', class :'clAd'})
    .val(Number(totAd || 0))
    .prop("readonly", true)
    .hide()
    .appendTo('#totale');

  $('<input/>').attr({type: "number", id:'idBB', name:'idBB', class :'clBB'})
    .val(Number(totBB || 0))
    .prop("readonly", true)
    .hide()
    .appendTo('#totale');

  aggiornaTotale();
}

function display(){
  $('#areaCentrale').empty();

  createLayoutBase();
  createHeader();
  createTableSection();
  createActions();
  loadProdotti($('#selProd'), $('#idProd'));
}

function createLayoutBase(){
  $('#areaCentrale').append(`
    <div id="roomContainer" class="container my-4">
      <div class="card shadow-sm">
        <div class="card-body" id="roomBody"></div>
      </div>
    </div>
  `);
}

function createHeader(){
  $('#roomBody').append(`
    <div class="row g-3 mb-3">

      <div class="col-md-2">
        <label>Prenotazione</label>
        <input id="preno" class="form-control" readonly>
      </div>

      <div class="col-md-3">
        <label>Cognome</label>
        <input id="cognome" class="form-control" readonly>
      </div>

      <div class="col-md-3">
        <label>Nome</label>
        <input id="nome" class="form-control" readonly>
      </div>

      <div class="col-md-2">
        <label>Pax</label>
        <input id="pax" class="form-control" readonly>
      </div>

      <div class="col-md-2">
        <label>Camera</label>
        <div id="camera" class="fw-bold"></div>
      </div>

      <div class="col-md-3 mt-2">
        <label>Dal</label>
        <input id="dayIn" class="form-control" readonly>
      </div>

      <div class="col-md-3 mt-2">
        <label>Al</label>
        <input id="dayOut" class="form-control" readonly>
      </div>

      <div class="col-md-3 mt-2">
        <label>Tariffa</label>
        <input id="tariffa" class="form-control" readonly>
      </div>

    </div>
  `);
}

function createTableSection(){
  $('#roomBody').append(`
    <div class="table-responsive">
      <table id="tableAdd" class="table table-striped table-hover">
        <thead class="table-light">
          <tr>
            <th></th>
            <th>Data</th>
            <th>Reparto</th>
            <th>Descrizione</th>
            <th>Qta</th>
            <th>Prezzo</th>
            <th>Tot</th>
            <th></th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  `);
  $('#roomBody').append(`
    <div class="mt-3 p-3 bg-light border rounded">
      <div class="d-flex justify-content-end">
        <h5 class="mb-0">
          Totale: <span id="totaleFinale">€ 0.00</span>
        </h5>
      </div>
    </div>
  `);
  $('#roomBody').append('<div id="totale" class="d-none"></div>');
}

function createActions(){
  $('#roomBody').append(`
    <div class="d-flex gap-2 flex-wrap mt-3">
      <select id="selProd" class="form-select w-auto"></select>
      <select id="quantita" class="form-select w-auto">
        <option value="">Qta</option>
        ${[...Array(10)].map((_,i)=>`<option>${i+1}</option>`).join('')}
      </select>

      <button id="addebita" class="btn btn-success">Addebita Prodotto</button>
      <button id="pernottamento" class="btn btn-primary">Addebita Pernottamento</button>
	    <button id="modificaSoggiorno" class="btn btn-primary">Modifica Soggiorno</button>
      <button id="btnStornoAddebito" class="btn btn-outline-danger">Storno Addebito</button>
      <button id="btnStornoBB" class="btn btn-outline-warning">Storno BB</button>
      <button id="btnTrasfAdd" class="btn btn-outline-primary">Trasferisci addebito</button>
      <button id="btnCKout" class="btn btn-danger">Vai al Check-out</button>
      <button class="btn btn-danger" id="btnClose">Chiudi</button>
    </div>
  `);
}

function displayAd(numCam){ 
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/gestioneAddebiti.php",
	  data : "id_camera="+numCam,
	  dataType : "json"
  });
	jqxhr.done(function(datiRisposta){	 
		console.log('qui done'); 
	  for(let x in datiRisposta){		 
		 let idProd   = datiRisposta[x].id;
		 let prodotto = datiRisposta[x].prodotto;
		 let reparto  = datiRisposta[x].reparto;
		 let data     = datiRisposta[x].data;
		 let prezzo   = datiRisposta[x].prezzo;
		 let quantita = datiRisposta[x].quantita;
		 if(prodotto != undefined){			      
			  let totAdd = prezzo * quantita;
			  $('#tableAdd tbody').append(
			    "<tr>" +
			      "<td><input type='hidden' value='"+idProd+"'></td>" +
			      "<td>"+convertDate(data)+"</td>" +
			      "<td>"+reparto+"</td>" +
			      "<td>"+prodotto+"</td>" +
			      "<td>"+quantita+"</td>" +
			      "<td>€ "+prezzo+"</td>" +
			      "<td>€ "+totAdd+"</td>" +
			      "<td><input type='checkbox' class='row-selector' data-entry-type='addebito' name='selAction[]' value='"+idProd+"'></td>" +
			    "</tr>"
			  );
		 }
	  } 
	  aggiornaTotale();
  }).fail(function(xhr){ 
	 console.log("STATUS:", xhr.status);
     console.log("RESPONSE:", xhr.responseText);
     logOptionalAjaxError('displayAd', xhr);
  }); 
}

function aggiornaTotale(){
  let ad = parseFloat($('#idAd').val() || 0);
  let bb = parseFloat($('#idBB').val() || 0);
  
  if ($('#idAd').length === 0 || $('#idBB').length === 0) {
    let tableTotal = 0;
    $('#tableAdd tbody tr').each(function() {
      let rowTotalText = $(this).find('td').eq(6).text().replace(/[^\d.,]/g, '').replace(',', '.');
      tableTotal += parseFloat(rowTotalText) || 0;
    });
    $('#totaleFinale').text("€ " + tableTotal.toFixed(2));
    console.log('Using table fallback total:', tableTotal.toFixed(2));
    return;
  }
  
  let total = ad + bb;
  $('#totaleFinale').text("€ " + total.toFixed(2));
}

function stornoAdd(){	// gestione storni addebiti
  const selectedRows = $("input.row-selector[data-entry-type='addebito']:checked");
  if(selectedRows.length === 0){
    alert('Seleziona almeno un addebito da stornare');
    return;
  }
  if(!window.confirm('Confermi lo storno degli addebiti selezionati?')){
    return;
  }  
  selectedRows.each(function () {
      let ckProd = $(this).val();
      let jqxhr = $.ajax({
        type : "POST",
        url : window.SITE_URL + "actions/storno.php",
        data : "id="+ckProd,
        dataType : "json",
        async : true,
      });
      jqxhr.done(function(){	  
        let cam = sessionStorage.getItem('camera');
        if (cam) displayCam(cam);		      
      }).fail(function(){ 
        alert("Operazione fallita BB!!!");
      });
  });
}

function stornoBB(){	// gestione storni bb
 const selectedRows = $("input.row-selector[data-entry-type='bb']:checked");
 if(selectedRows.length === 0){
   alert('Seleziona almeno una riga BB da stornare');
   return;
 }
 if(!window.confirm('Confermi lo storno delle righe BB selezionate?')){
   return;
 }  
 selectedRows.each(function () {
    let ckBB = $(this).val();
    let jqxhr = $.ajax({
      type : "POST",
      url : window.SITE_URL + "actions/stornoBB.php",
      data : "id="+ckBB,
      dataType : "json",
      async : true,
    });
    jqxhr.done(function(){	  
      let cam = sessionStorage.getItem('camera');
      if (cam) displayCam(cam);		      
    }).fail(function(){ 
      alert("Operazione fallita BB!!!");
    });
 });
}

function trasfAdd(){      // gestione trasferimento addebiti 
	let newCam = document.getElementById('camTrasf').value;
  const selectedRows = $("input.row-selector[data-entry-type='addebito']:checked");

  if (!newCam || newCam === 'Seleziona camera') {
    $('#msgTrasf').html('<h4>Seleziona una camera di destinazione</h4>');
    return;
  }

  if (selectedRows.length === 0) {
    $('#msgTrasf').html('<h4>Seleziona almeno un addebito da trasferire</h4>');
    return;
  }

  $('#msgTrasf').empty();

  const requests = [];
  selectedRows.each(function () {
    requests.push($.ajax({
      type : "POST",
      url : window.SITE_URL + "actions/trasfAdd.php",
      data : {
        id_camera: newCam,
        id: $(this).val()
      },
      dataType : "json"
    }));
  });

  $.when.apply($, requests).done(function(){
    $('#msgTrasf').html('<h4>Trasferimento effettuato</h4>');
    let cam = sessionStorage.getItem('camera');
    if (cam) {
      displayCam(cam);
    }
  }).fail(function(xhr){
    const response = xhr.responseJSON;
    $('#msgTrasf').html(`<h4>${response?.error || 'Operazione fallita'}</h4>`);
  });
}

function displayBB(numCam){   // display bb
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/displayBB.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  async : true,
  });
  jqxhr.done(function(parseRisposta){	 
  if(parseRisposta != ''){
		for(let i in parseRisposta){			
		  let idBB = parseRisposta[i].id;		  
		  let tariffa = parseRisposta[i].tariffa;
		  let data = parseRisposta[i].data;	
          //let totBB = parseRisposta[i].tot;		  		   		  	  
		  let idPreno = parseRisposta[i].id_prenotazione;
		  if(tariffa != undefined){
			  let addBBrow = "<tr><td><input type='hidden' value='"+idBB+"'></td><td>"+convertDate(data)+"</td><td>Arrangiamento</td><td>BB</td><td>1</td><td>€ "+tariffa+"</td><td>€ "+tariffa+"</td><td><input type='checkbox' class='row-selector' data-entry-type='bb' value='"+idBB+"'></td></tr>"; 
			   $('#tableAdd tbody').append(addBBrow);			   		  
		    }
		  }					
        }
		aggiornaTotale();
  }).fail(function(xhr){ 
     logOptionalAjaxError('displayBB', xhr);
  });
}

function displayModifica(numCam){  // gestione modifica dati 
  let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/gestioneDatiModifica.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  async : true,
  });
  jqxhr.done(function(risposta8){	       	  	  
	  let datiRisposta = risposta8;		  
	  for(let x in datiRisposta){		 		         
		 let idPreno = datiRisposta[x].id_prenotazione;
		 let cognome = datiRisposta[x].cognome;
		 let nome = datiRisposta[x].nome;
		 let pax = datiRisposta[x].pax;
		 let camera = datiRisposta[x].id_camera;
		 let giornoIn = datiRisposta[x].giorno_in;
		 let giornoOut = datiRisposta[x].giorno_out;
		 let tariffa = datiRisposta[x].tariffa;		 
		 displayDati = {cognome : cognome, nome : nome, camera : camera, giornoIn : giornoIn, giornoOut : giornoOut, tariffa : tariffa, pax : pax};
	    } 			
		 $('#cognomeModifica').val(displayDati.cognome);
		 $('#nomeModifica').val(displayDati.nome);
		 $('#id_camera_mod').val(displayDati.camera);
		 $('#inModifica').val(normalizeDateForInput(displayDati.giornoIn));
		 $('#outModifica').val(normalizeDateForInput(displayDati.giornoOut));
		 $('#tariffaModifica').val(displayDati.tariffa);
		 $('#paxModifica').val(displayDati.pax); 
	}).fail(function(xhr){ 
     logOptionalAjaxError('displayModifica', xhr);
   }); 
}

$(document).on('submit', '#formModificaSoggiorno', function(e){
  e.preventDefault();
  let formData = $(this).serialize();
  $.ajax({
    type: "POST",
    url: window.SITE_URL + "actions/modificaSoggiorno.php",
    data: formData,
    dataType: "json"
  })
  .done(function(response){
    console.log("RISPOSTA:", response);
    if(response.success){
      alert("Soggiorno aggiornato");
      const modalElement = document.getElementById('mbModifica');
      const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
      modalInstance.hide();
      // ricarica dati camera
      let cam = sessionStorage.getItem('camera');
      displayCam(cam);
    } else {
      alert(response.error || "Errore aggiornamento");
    }
  })
  .fail(function(xhr){
    console.error("ERRORE:", xhr.responseText);
    alert("Errore server");
  });
});

function modificaSoggiorno(){
  let cam = sessionStorage.getItem('camera');
  $('#id_camera_mod').val(displayDati.camera || cam || '');
  $('#cognomeModifica').val(displayDati.cognome || $('#cognome').val() || '');
  $('#nomeModifica').val(displayDati.nome || $('#nome').val() || '');
  $('#inModifica').val(normalizeDateForInput(displayDati.giornoIn || $('#dayIn').val()));
  $('#outModifica').val(normalizeDateForInput(displayDati.giornoOut || $('#dayOut').val()));
  $('#paxModifica').val(displayDati.pax || $('#pax').val() || '');
  $('#tariffaModifica').val(displayDati.tariffa || '');
  const finestraModal3 = bootstrap.Modal.getOrCreateInstance(document.getElementById('mbModifica'));
  finestraModal3.show();
}

function addMB(numCam){   // display addebiti nella modal ck-out
	$('#tableMB tbody').empty();
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/gestioneAddebiti.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  async : true,
  });
	jqxhr.done(function(datiRisposta){	  
	  for(let x in datiRisposta){		 
		 //createTable(); // ok        
		 let prodotto = datiRisposta[x].prodotto;
		 let reparto = datiRisposta[x].reparto;
		 let data = datiRisposta[x].data;    
		 let prezzo = datiRisposta[x].prezzo;	 
	     let quantita = datiRisposta[x].quantita;		   
		 if(prodotto != undefined){
			  let totAdd = prezzo*quantita;	
		      let rowAdd = "<tr><td>"+convertDate(data)+"</td><td>"+reparto+"</td><td>"+prodotto+"</td><td>"+quantita+"</td><td>€ "+prezzo+"</td><td>€ "+totAdd+"</td></tr>";		  		  		  								  			  
			  $('#tableMB tbody').append(rowAdd);		 
			}
	    } 
      aggiornaTotaleMBView();
  }).fail(function(xhr){ 
     logOptionalAjaxError('addMB', xhr);
   }); 
}

function bbMB(numCam){	 // display bb nella modal ck-out
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/displayBB.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  async : true,
  });
  jqxhr.done(function(parseRisposta){ 
  if(parseRisposta != ''){
		for(let i in parseRisposta){			
		  let tariffa = parseRisposta[i].tariffa;
		  let data = parseRisposta[i].data;		  		   		    
		  let idPreno = parseRisposta[i].id_prenotazione;
		  if(tariffa != undefined){			   
	          let addBBrowMB = "<tr><td>"+convertDate(data)+"</td><td>Arrangiamento</td><td>BB</td><td>1</td><td>€ "+tariffa+"</td><td>€ "+tariffa+"</td></tr>";			   			   		   
			   $('#tableMB tbody').append(addBBrowMB);		  
		    }
		  }					
        }
      aggiornaTotaleMBView();
  }).fail(function(xhr){ 
     logOptionalAjaxError('bbMB', xhr);
  });
	
}

function totAd(numCam){   // gestione display totale addebiti
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/conteggioAd.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  //async : false,
  });
  jqxhr.done(function(parseRisposta){ 
  if(parseRisposta != ''){
		for(let i in parseRisposta){			
		  let totAd = parseRisposta[i].totAd;		 
		  if(totAd != undefined){		
				$('<input/>').attr({type: "number", id:'idAd', name:'idAd', class :'clAd'}).appendTo('#totale');								
				$('#idAd').val(totAd);
				$('#idAd').hide();										
				$('#idAd').prop("readonly", true);				
		    }
		  }				       
        }
  }).fail(function(xhr){ 
     logOptionalAjaxError('totAd', xhr);
  });
}

function totBB(numCam){   // gestione display totale bb
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/conteggioBB.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  //async : false,
  });
  jqxhr.done(function(parseRisposta){	  	 
  if(parseRisposta != ''){
		for(let n in parseRisposta){			
		  let totBB = +parseRisposta[n].totBB;   
		  if(totBB != undefined){			  
			  let inputTotBB = $('<input/>').attr({type: "number", id: 'idBB', name: 'idBB', class : 'clBB'});			  				
				$(inputTotBB).val(totBB);
				$(inputTotBB).prop("readonly", true);
				$(inputTotBB).appendTo('#totale');							
		    }	
		  }					
        }
        aggiornaTotale();
  }).fail(function(xhr){ 
     logOptionalAjaxError('totBB', xhr);
  });
}

function totAdMB(numCam){     // gestione display totale addebiti nella modal ck-out
	$('#idAdMB').remove();
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/conteggioAd.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
  });
  jqxhr.done(function(parseRisposta){ 
  if(parseRisposta != ''){
		for(let i in parseRisposta){			
		  let totAd = parseRisposta[i].totAd;		 
		  if(totAd != undefined){						
				$('<input/>').attr({type: "number", id:'idAdMB', name:'idAdMB', class :'clAdMB'}).appendTo('#totaleMB');				
				$('#idAdMB').val(totAd);
				$('#idAdMB').hide();											
				$('#idAdMB').prop("readonly", true);										
		    }
		  }				       
        }
      aggiornaTotaleMBView();
  }).fail(function(xhr){ 
     logOptionalAjaxError('totAdMB', xhr);
  });
}

function totBBMB(numCam){     // gestione display totale bb nella modal ck-out
	$('#idBBMB').remove();
	let jqxhr = $.ajax({
	  type : "POST",
	  url : window.SITE_URL + "actions/conteggioBB.php",
	  data : "id_camera="+numCam,
	  dataType : "json",
	  //async : false,
  });
  jqxhr.done(function(parseRisposta){	   
  if(parseRisposta != ''){
		for(let n in parseRisposta){			
		  let totBBMB = +parseRisposta[n].totBB;	  
		  if(totBBMB != undefined){			  			  
			  let inputTotBBMB = $('<input/>').attr({type: "number", id: 'idBBMB', name: 'idBBMB', class : 'clBBMB'});								
				$(inputTotBBMB).val(totBBMB);
				$(inputTotBBMB).prop("readonly", true);
				$(inputTotBBMB).appendTo('#totaleMB');							
		    }	
		  }					
        }
		aggiornaTotaleMBView();
  }).fail(function(xhr){ 
     logOptionalAjaxError('totBBMB', xhr);
  });
}


function displayCam(numCam){ 
  // salva camera corrente
  sessionStorage.setItem('camera', numCam);
  const currentRoomElement = document.getElementById('currentRoom');
  if (currentRoomElement) {
    currentRoomElement.innerHTML = numCam;
  }

  $.ajax({
    type: "POST",
    url: window.SITE_URL + "actions/cameraDettaglio.php",
    data: { id_camera: numCam },
    dataType: "json"   
  })

  .done(function(cameraDettaglio){
    cameraDettaglioCache = {
      camera: String(numCam),
      data: cameraDettaglio
    };
    display();
    const dati = cameraDettaglio && cameraDettaglio.stay ? cameraDettaglio.stay : null;

    // controllo dati
    if (!dati) {
      cameraDettaglioCache = {
        camera: String(numCam),
        data: cameraDettaglio
      };
      // Camera libera, lascia campi vuoti
      $('#preno').val('');
      $('#cognome').val('');
      $('#nome').val('');
      $('#pax').val('');
      $('#camera').html(numCam);
      $('#dayIn').val('');
      $('#dayOut').val('');
      $('#tariffa').val('');
      $('#cognomeMB').val('');
      $('#nomeMB').val('');
      $('#cameraMB').val('');
      $('#tariffaMB').val('');
      $('#camCKout').val('');
      return;
    }

    // popolamento campi
    $('#preno').val(dati.id_prenotazione || '');
    $('#cognome').val(dati.cognome || '');
    $('#nome').val(dati.nome || '');
    $('#pax').val(dati.pax || '');
    $('#camera').html(numCam);
    $('#dayIn').val(dati.giorno_in ? convertDate(dati.giorno_in) : '');
    $('#dayOut').val(dati.giorno_out ? convertDate(dati.giorno_out) : '');
    $('#tariffa').val(dati.tariffa || '');
    displayDati = {
      cognome: dati.cognome || '',
      nome: dati.nome || '',
      camera: dati.id_camera || numCam,
      giornoIn: dati.giorno_in || '',
      giornoOut: dati.giorno_out || '',
      tariffa: dati.tariffa || '',
      pax: dati.pax || ''
    };

    // dati per modali
    $('#cognomeMB').val(dati.cognome || '');
    $('#nomeMB').val(dati.nome || '');
    $('#cameraMB').val(dati.id_camera || '');
    $('#tariffaMB').val(dati.tariffa || '');
    $('#camCKout').val(dati.id_camera || '');

    // reset dei contenitori dinamici
    $('#tableAdd tbody').empty();
    $('#totale').empty();
    $('#totaleMB').empty();
    $('#tableMB tbody').empty();

    renderMainAddebiti(Array.isArray(cameraDettaglio.addebiti) ? cameraDettaglio.addebiti : []);
    renderMainPernottamenti(Array.isArray(cameraDettaglio.pernottamenti) ? cameraDettaglio.pernottamenti : []);
    renderMainTotals(cameraDettaglio.totAd, cameraDettaglio.totBB);

    // eventi bottoni
    $('#addebita').off().on('click', function(){
      addebito(numCam);
    });

    $('#pernottamento').off().on('click', function(){
      bbGiornaliero(numCam);
    });

  })

  .fail(function(xhr){
    console.error("Errore AJAX:", xhr.responseText);
    alert("Errore nel caricamento dati camera");
  });
}

function bbGiornaliero(numCam){

  $.ajax({
    type: "POST",
    url: window.SITE_URL + "actions/filePernottamento.php",
    data: { id_camera: numCam },
    dataType: "json"
  })

  .done(function(risposta3){
    if (!risposta3 || risposta3.success !== true) return;
    if (!risposta3.inserted) {
      alert("Il BB di oggi risulta gia addebitato per questa camera.");
    }
    displayCam(numCam);
  })
  .fail(function(xhr){
    const message = xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)
      ? xhr.responseJSON.error || xhr.responseJSON.message
      : "Operazione fallita!!!";
    alert(message);
  });
}

function addebito(numCam){  // gestione addebito vari (NON bb)
  let qtySel = document.getElementById('quantita').selectedIndex > 0 ? document.getElementById('quantita').selectedIndex : alert('seleziona la quantità');
  let checkProd = $('#selProd').find(":selected").val();
  let jqxhr = $.ajax({
    type : "POST",
    url : window.SITE_URL + "actions/fileAddebiti.php",
    data : "selProd="+checkProd+"&id_camera="+numCam+"&quantita="+qtySel,
    dataType : "json"
  });
  jqxhr.done(function(risposta2){
    if(risposta2 != ''){
      displayCam(numCam);
    }
  }).fail(function(){
     alert("Operazione fallita!!!");
  });
}

function gestioneTrasf(){  // modal trasferimento addebiti
  const selectedRows = $("input.row-selector[data-entry-type='addebito']:checked");
  if (selectedRows.length === 0) {
    alert('Seleziona almeno un addebito prima di aprire la finestra di trasferimento');
    return;
  }

  const currentCamera = sessionStorage.getItem('camera') || '';
  $('#currentRoom').text(currentCamera);
  $('#msgTrasf').empty();
  $('#camTrasf').val('Seleziona camera');
  const modalElement = document.getElementById('staticBackdrop');
  if (!modalElement) {
    alert('Modal trasferimento non trovata');
    return;
  }

  if (modalElement.parentElement !== document.body) {
    document.body.appendChild(modalElement);
  }

  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => backdrop.remove());
  document.body.classList.remove('modal-open');
  document.body.style.removeProperty('padding-right');

  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
  modalInstance.show();
}

function apriCKout(){  // modal del ck-out
  const cam = sessionStorage.getItem('camera');
  if (cam) {
    resetCheckoutModalView();

    if (cameraDettaglioCache && cameraDettaglioCache.camera === String(cam)) {
      const cameraDettaglio = cameraDettaglioCache.data || {};
      renderCheckoutModalRows(
        Array.isArray(cameraDettaglio.addebiti) ? cameraDettaglio.addebiti : [],
        Array.isArray(cameraDettaglio.pernottamenti) ? cameraDettaglio.pernottamenti : []
      );
      renderCheckoutModalTotal(cameraDettaglio.totAd, cameraDettaglio.totBB);
    } else {
      fetchJson(window.SITE_URL + "actions/cameraDettaglio.php", { id_camera: cam })
      .done(function(cameraDettaglio) {
        cameraDettaglioCache = {
          camera: String(cam),
          data: cameraDettaglio
        };
        renderCheckoutModalRows(
          Array.isArray(cameraDettaglio.addebiti) ? cameraDettaglio.addebiti : [],
          Array.isArray(cameraDettaglio.pernottamenti) ? cameraDettaglio.pernottamenti : []
        );
        renderCheckoutModalTotal(cameraDettaglio.totAd, cameraDettaglio.totBB);
      }).fail(function(xhr) {
        logOptionalAjaxError('apriCKout', xhr);
        resetCheckoutModalView();
      });
    }
  }
  const modalElement = document.getElementById('mb');
  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
  modalInstance.show();
}
function refresh(){
	 window.location.href = window.SITE_URL + 'index.php?page=home';
 }

$(document).on('click', '#modificaSoggiorno', function(event) {
  event.preventDefault();
  modificaSoggiorno();
});

$(document).on('click', '#btnStornoAddebito', function(event) {
  event.preventDefault();
  stornoAdd();
});

$(document).on('click', '#btnStornoBB', function(event) {
  event.preventDefault();
  stornoBB();
});

$(document).on('click', '#btnTrasfAdd', function(event) {
  event.preventDefault();
  gestioneTrasf();
});

$(document).on('click', '#btnConfermaTrasfAdd', function(event) {
  event.preventDefault();
  trasfAdd();
});

$(document).on('click', '#btnCKout', function(event) {
  event.preventDefault();
  apriCKout();
});

$(document).on('click', '#btnClose', function(event) {
  event.preventDefault();
  refresh();
});
 
function loadProdotti(selectProdotti, inputIdProd) {
    const renderProdotti = function(prodotti) {
        $(selectProdotti).empty();
        if (prodotti.length === 0) {
            $(selectProdotti).append($('<option>').text('Nessun prodotto disponibile'));
            return;
        }
        $(selectProdotti).append(
        $('<option>')
            .attr({ value: "", disabled: true, selected: true })
            .text('Seleziona un Prodotto')
            );
        prodotti.forEach(function(prod) {
            $(selectProdotti).append($('<option>').attr({class: 'optProd', value: prod.idProd}).text(prod.prodotto));
        });
        $(inputIdProd).val(prodotti[0].id_addebito);
    };

    if (prodottiCache) {
        renderProdotti(prodottiCache);
        return;
    }

    // Chiamata AJAX per ottenere i prodotti
    $.ajax({
        type: "GET",
        url: window.SITE_URL + "actions/getProdotti.php",  // Crea un endpoint per ottenere i prodotti
        dataType: "json",
        success: function(data) {
            if (data.error) {
                console.error("Errore: " + data.error);
                alert("Sessione scaduta. Ricarica la pagina e accedi nuovamente.");
                return;
            }
            prodottiCache = Array.isArray(data) ? data : [];
            renderProdotti(prodottiCache);
        },
        error: function(xhr, status, error) {
            console.error("Errore nel caricamento dei prodotti:", status, error);
            $(selectProdotti).append($('<option>').text('Errore caricamento prodotti'));
        }
    });
}

export { displayCam, displayAd, displayBB, displayModifica, totAd, totBB, addMB, bbMB, totAdMB, totBBMB, bbGiornaliero, addebito, gestioneTrasf, modificaSoggiorno, apriCKout, refresh, loadProdotti };

window.displayCam = displayCam;
window.displayAd = displayAd;
window.displayBB = displayBB;
window.displayModifica = displayModifica;
window.totAd = totAd;
window.totBB = totBB;
window.addMB = addMB;
window.bbMB = bbMB;
window.totAdMB = totAdMB;
window.totBBMB = totBBMB;
window.bbGiornaliero = bbGiornaliero;
window.addebito = addebito;
window.gestioneTrasf = gestioneTrasf;
window.modificaSoggiorno = modificaSoggiorno;
window.apriCKout = apriCKout;
window.refresh = refresh;
window.loadProdotti = loadProdotti;
window.convertDate = convertDate;
