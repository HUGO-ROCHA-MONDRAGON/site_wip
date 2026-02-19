<!DOCTYPE html>
<html>
<head>
	
	<!---------------------------- Paramètres ----------------------------->
	<?php include("Documents/Param.php"); ?>

		
		
	<!-- CARTE GOOGLE MAPS -->
		
	<script src="https://maps.googleapis.com/maps/api/js"></script>
    <script>
      function initialize() {
        var mapCanvas = document.getElementById('map_canvas');
        var mapOptions = {
          center: new google.maps.LatLng(48.870036, 2.273419),
          zoom: 15,
          mapTypeId: google.maps.MapTypeId.ROADMAP
        }
        var map = new google.maps.Map(mapCanvas, mapOptions)
      }
      google.maps.event.addDomListener(window, 'load', initialize);
    </script>

		
		
<body>
	<div id="bloc_page">
	<!---------------------------- En-tête de la page ----------------------------->
		<header>
		<!---------------------------- Bannière ----------------------------->
			
			<?php include("Documents/Banniere.php"); ?>
			 
		 <!---------------------------- MENU ----------------------------->		 	 
		 
			<?php include("Documents/Menu.php"); ?>
			
		</header>
		
		
		<!---------------------------- Zone de l'image d'accueil  ----------------------------->
	
		<?php include("Documents/News.php"); ?>
		
		
	</div>	
	
	
	<!---------------------------- Contenu de la page  ----------------------------->
	
	
	
	<div id="bloc_page2">
	
		<section id="art_princ">
			<article id="art">
					
				<h1> Contacts </h1>
				
				
					<P style="margin-top:2em">
					<B> <span style="color: rgb(10,10,211);"> Mme Laure LEVENT </span></B>
					<BR> <I> Sécrétariat du master 272 Ingénierie Economique et Financière </I> </BR>
					
					<P>
					<B> Adresse Postale : </B>
					<BR> Master 272 Ingénierie Economique et Financière
					<BR> Place du Maréchal de Lattre de Tassigny
					<BR> 75016 Paris
					
					<P style="margin-top:-0.2em">
					<B> Adresse e-mail :</B> <a href="mailto:laure.levent@dauphine.fr" class="liens">laure.levent@dauphine.fr</a>
					<P style="margin-top:-0.2em">
					<B> Téléphone : </B> +33 (0)1 44 05 47 88
					
					<P style="margin-top:-0.2em">
					<B> Bureau : </B> D405
				
				
						
				
					&nbsp;
					<P style="margin-top:2em"> 
					<span style="color: rgb(10,10,211);"> <B> Association RELIEF </B> </span> 
					<BR style="line-height:1em"> <I> Association du master 272 </I> </BR>
					
					<P style="margin-top:-0.2em">
					<B> Adresse e-mail :</B> <a href="mailto:association.master272@gmail.com" class="liens">association.master272@gmail.com</a>
					
				
				
				&nbsp;
				<h1 style="margin-top:2.5em" > Venir à Dauphine (Campus Porte Dauphine)</h1>
				
				
				<P style="margin-top:2em">
				<span style="color: rgb(10,10,211);"> <B>Accès principal :</B> </span> Boulevard Lannes </P> 

				<P> <B>En voiture : </B> Rejoindre le périphérique puis emprunter la sortie Porte Dauphine. 
					<BR> <span  style="margin-left:5.1em"> Rejoindre ensuite la Place du Maréchal de Lattre de Tassigny. </span>

				<P style="margin-bottom:-0.5em"> <B> En transports en commun : </B> </P>
				<UL>
					<LI> <B>Bus :</B> ligne petite ceinture PC1, arrêt Porte Dauphine. 
					<LI> <B>Métro :</B> ligne 2 (Nation / Porte Dauphine) , station Porte Dauphine, sortie Avenue Bugeaud.
					<LI> <B>RER :</B> ligne C, station Avenue Foch. 
				</UL>

				<div id="map_canvas"></div>

				
				
			</article>
			
			
			<aside id="asid_nav">
			
			
			
				<div class="titre_coté_contact" style="font-size: 1.3em">
					Responsables de formation
				</div>
				<img src="Images/bar.png" />
				<P style="font-size :1em"> <B>M Philippe BERNARD</B>
				<BR style="font-size :0.8em"> Maître de Conférences</P>
				
				<P style="font-size :1em"><B>M Frédéric PELTRAULT</B>
				<BR style="font-size :0.8em"> Maître de Conférences</P>
				
			</aside>
			
			
		</section>

</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>

</footer>



</html>


