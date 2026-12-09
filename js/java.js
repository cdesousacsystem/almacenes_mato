//funcao abrir pagina em div
try{
xmlhttp = new XMLHttpRequest();
}
catch(ee){
try{
xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
}
catch(e){
try{
xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
}
catch(E){
xmlhttp = false;
}
}
}
div_base = "";
function abre(arquivo,metodo,div){
div_base = div;
xmlhttp.open(metodo,arquivo);
xmlhttp.onreadystatechange=conteudo
xmlhttp.send(null)
}
function conteudo() {
nova_div = div_base;
document.getElementById(nova_div).innerHTML="<table><tr><td bgcolor='#ffffff' align='center'><img src='img/cargando2.gif'><br><font color='black' size='2'><b>aguarde...</b></font></td></tr></table>"
if (xmlhttp.readyState==4){
document.getElementById(nova_div).innerHTML=xmlhttp.responseText
}
}
//fim funcao abrir pagina em div
//funcion colorear tr
function colorear(sel){
    //if(sel.checked == true)document.getElementById(sel.name).style.background = '#00FF00';
    //else
    document.getElementById(sel).style.background = '#FFFFFF';
    alert('popopo');
}
//fin colorear tr
//validar formulario
function valida_form(ele){
   var nerr=0;

        numero = ele.elements.length
        erro = "";
        for(i=0; i<numero; i++){
                if(ele.elements[i].alt == "yes"){
                        if(ele.elements[i].name == "correo" || ele.elements[i].name == "e-mail" || ele.elements[i].name == "mail"){
                                if(ele.elements[i].value.indexOf('@')==-1 || ele.elements[i].value.indexOf('.')==-1){
                                erro = erro + "Preencha o campo '"+ ele.elements[i].name.toUpperCase() +"' corretamente. \n"
                                nerr++;
                                }
                        }else{
                                if(ele.elements[i].value=="" || ele.elements[i].value==" "){
                                erro = erro + "Rellene el campo '"+ ele.elements[i].name.toUpperCase() +"'. \n"
                                nerr++;
                                }
                        }
                }
                if(ele.elements[i].title == "yes"){
                        if(ele.elements[i].value=="" || ele.elements[i].value==" "){
                        erro = erro + "Rellene el campo '"+ ele.elements[i].name.toUpperCase() +"'. \n"
                        nerr++;
                        }
                }
        }

        if(erro != ""){
                alert("Errors: "+nerr+" \n"+erro);
                return false
        }else{
                return true
        }
}
//fin validar formulario

//funcion confirma cierre ejercicio (llamada en menu2)
function si_cierra_eje()
{
 if(confirm('Se crear� una base de datos para el nuevo ejercicio. �Aceptar? ')==true)
 {
   window.location.href="index_login.php?pagina=includes/creabase.php";
   return true;
 }
 else{
   return false;
 }
}
//fin funcion confirma cierre

//verifica si hay campos seleccionados para montar impresion
function seleccionados(control) {
	marcados = 0;
	for (i = 0, total = control.options.length; i < total; i ++)
		marcados += (control.options[i].selected);// ? 1 : 0;
    //alert(marcados);
    return marcados;
}

//fin verifica
// popup centro pantalla

function popcentro(url,nome,wi,he, settings){
    var  w, h, left, top

    w=screen.width
    h=screen.height

    left=(w-wi)/2
    top=(h-he)/2

    settings+=",width="+wi+",height="+he+", left="+left+", top="+top

    window.open(url, nome, settings)
}
//fin popcentro
function validafiltro()
{
 var select = document.getElementById('campos[]');
 if(select.value != "")
 {
 popcentro('','nuevaventana','800','700','scrollbars=yes');
 }
 else
 {
 alert('Hay que elegir, minimo, un campo para imprimir');
 return false;

 }
}

//solo abrir impresion en nueva ventana, sin validar campos
function nueva_ventana()
{
popcentro('','nuevaventana','800','700','scrollbars=yes');
}

//validar campo solo para numeros inteiros
function validar_inteiro(valor){
      //tento converter a inteiro.
     //se for um inteiro nao lhe afeta, se n�o for tenta convertelo
     valor = parseInt(valor)
         //alert(valor);
      //Comprovo se � um valor num�rico
      if (isNaN(valor)) {
      //alert('popo');
            //entao (nao e numero) devuelvo el valor cadena vacia
            document.frmti.tiempo.value="";
      }else{
            //No caso contrario (Se for um número) devolvo o valor
            document.frmti.tiempo.value=valor;
      }
}
//fin numeros inteiros

//funcion bloquear comillas
function comillas(caracter)
{
  var tecla;
  if(window.event)
  { // Internet Explorer
  tecla = event.keyCode;
  }
  else
  { // Firefox
  tecla = caracter.which;
  }

  if(tecla == 34 || tecla == 39 || tecla == 13) //bloqua que se escriba comillas simple(39) o dobles(34)
  {
  //alert('33');

  var targ=caracter.target; //alert(targ);
     if(targ == "[object HTMLTextAreaElement]" && tecla == 13)
       return true;
     else
       return false;
  }
  else
  {
  //alert('otra');
  return true;
  }
}

//fin bloquear comillas

//pestanas
function tab(pestana,panel)
{
   pst = document.getElementById(pestana);
   pnl = document.getElementById(panel);
   psts = document.getElementById('tabs').getElementsByTagName('li');
   pnls = document.getElementById('paneles').getElementsByTagName('div');

   // eliminamos las clases de las pesta�as
   for(i=0; i< psts.length; i++)
   {
   // Para evitar meternos en temas de dom
   // hacemos que la clase sea vac�o
      psts[i].className = '';
   }

   // A�adimos la clase "actual" a la pesta�a activa
   pst.className = 'actual';

   // ocultamos todos los paneles
   for(i=0; i< pnls.length; i++)
   {
      //alert(pnls[i].id);
      if(pnls[i].className!='div_in')
      pnls[i].style.display = 'none';
   }

   // Y mostramos el panel que nos interesa
   pnl.style.display = 'block';
}
//fin pestanas
////imprimir contenido de una div
function imprimir_div(iddiv)
{
var bName = navigator.appName;
var bVer = parseFloat(navigator.appVersion);

var contenido = document.getElementById(iddiv).innerHTML;
ventana=window.open("/print.php","ventana","width=700,scrollbars=yes");
ventana.document.open();
ventana.document.write('<html><head><title>Titulo</title><link rel="stylesheet" type="text/css" href="css/sitio.css"></head><body style="background-color: #FFFFFF">');

ventana.document.write(contenido);
ventana.document.close();
ventana.print();
ventana.focus();
}
///fin imprimir contenido div
/////validar campo hora
function valida_hora(campo)
{
var laCaja=document.getElementById(campo);
var valor="";                                    //los números que vayamos ingresando en la caja

/********
    MANEJADORES PARA EL CASO DE ERROR
********/
var capaError=document.getElementById("capaError");
var errorMostrandose=false;                        //variable de control que nos informa de si estamos mostrando la capaError
function mostrarError(errnum,str) {        //mostrar
    var cont;
    switch(errnum) {
        case 0: cont=str; break;
        case 1: cont="Caracter no permitido en esa posicion. Formato <b>HH:MM</b> 24h. Ejemplo: 16:48."; break;
        case 2: cont=laCaja.value+" no es una hora completa, termine de rellenarla por favor."; break;
        default: cont="Error de formato HH:MM"; break;
    }
    capaError.innerHTML=cont;
    capaError.style.visibility="visible";
    errorMostrandose=true;
    return false;
}
function ocultarError() {                //ocultar
    capaError.style.visibility="hidden";
    errorMostrandose=false;
    return true;
}


/********
    SUSTITUYE HH:MM DEL CAMPO POR LO QUE VAYAMOS ESCRIBIENDO
********/
function ponMascara(valueActual,mascaraTotal) {
    var mascara=mascaraTotal.substring( valueActual.length, mascaraTotal.length );
    laCaja.value=valueActual+mascara;
}

/********
    VALIDACI�N DE LA HORA: Devuelve true en caso de que el caracter sea v�lido en la posici�n pos para el formato HH:MM 24h
********/
function esValidoHHMM(c,pos) {
    if( pos==1 )                // primer caracter de las horas (entre 0 y 2)
        return /^[0-2]$/.test(c);
    else if( pos==2 )            // segundo caracter de las horas (depende del primero)
        return /^([0-1][0-9])|(2[0-3])$/.test(valor+c);
    else if( pos==3 || pos==4 )    // primer caracter de los minutos (entre 0 y 5)
        return /^[0-5]$/.test(c);
    else if( pos==5 )             // segundo caracter de los minutos (entre 0 y 9)
        return /^[0-9]$/.test(c);
    else                        // cualquier otro caso
      if(caracter.which == 9)
        return true;
      else
        return false;
}

/********
    COLOCACI�N DEL CURSOR: Da el foco a la caja colocando el cursor de inserci�n en la posici�n pos
********/
function ponCursorEnPos(pos){
    if(typeof document.selection != 'undefined' && document.selection){        //m�todo IE
        var tex=laCaja.value;
        laCaja.value='';
        forzar_focus();            //deber�a ser focus(), pero nos salta el evento y no queremos
        var str = document.selection.createRange();
        laCaja.value=tex;
        str.move("character", pos);
        str.moveEnd("character", 0);
        str.select();
    }
    else if(typeof laCaja.selectionStart != 'undefined'){                    //m�todo est�ndar
        laCaja.setSelectionRange(pos,pos);
        forzar_focus();            //deber�a ser focus(), pero nos salta el evento y no queremos
    }
}

/********
    ONKEYPRESS: controlar� cada caracter, si es especial haremos su funci�n, si es v�lido lo escribir�, y si es inv�lido muestra error
********/
laCaja.onkeypress=function(e){
    var code;
    if (!e) var e = window.event;
    if (e.keyCode) code = e.keyCode;            // detectamos el codigo de la tecla
    else if (e.which) code = e.which;
    var caracter = String.fromCharCode(code);    // extraemos su caracter
    if (code==8) {        // caracter BACKSPACE para borrar números de la caja
        // borramos un caracter de valor, y si hay un ":" borramos dos
        if(valor.length==3)                    //hay colocado HH:
            valor=valor.substring(0,1);             //dejamos H
        else if(valor.length>0)                //si hay algo que borrar, borramos un caracter
            valor=valor.substring(0,valor.length-1);
        ponMascara(valor,"00:00");                    //actualizamos el contenido
        ponCursorEnPos(valor.length);                //movemos el cursor ya que el contenido ha sido modificado
        if(errorMostrandose) ocultarError();        //ocultamos el error si hubiera
    }
    else if( esValidoHHMM(caracter, valor.length+1) ) {        // si es un número v�lido en el contexto, lo Añadiremos
        if(valor.length==2)
            valor+=":";
        if(valor.length<"00:00".length)
            valor+=caracter;
        ponMascara(valor,"00:00");                //actualizamos el contenido
        ponCursorEnPos(valor.length);            //movemos el cursor ya que el contenido ha sido modificado
        if(errorMostrandose) ocultarError();    //ocultamos el error si hubiera
    }
    else
        mostrarError(1);    // caracter NO PERMITIDO
    return false;        //nunca aceptaremos que el evento contin�e, controlaremos el value siempre nosotros
}

/********
    MANEJADOR PARA EL FOCO: Funci�n para el evento onfocus
********/
function focus_handler() {
    ponCursorEnPos(valor.length);
}
laCaja.onfocus=focus_handler;

/********
    MANEJADOR PARA EL FOCO: hace el focus sin hacer saltar el evento onfocus, es decir, sin hacer saltar focus_handler
********/
function forzar_focus() {
    laCaja.onfocus=null;                            //quito
    laCaja.focus();                                    //hago
    setTimeout("laCaja.onfocus=focus_handler",1);    //pongo (retrasado para IE...)
}

/********
    ONBLUR: Comprueba si la hora est� a medias para escribir el error
********/
laCaja.onblur=function() {
    if(valor.length>0 && valor.length<5)        //hora incompleta
        mostrarError(2);
    else if(errorMostrandose) ocultarError();    //ocultamos el error si hubiera
}


//ponMascara("","HH:MM");        //inicializaci�n

}


