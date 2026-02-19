<!DOCTYPE html>
<html>
<head>
	
	<!---------------------------- Paramètres ----------------------------->
	<?php include("Documents/Param.php"); ?>

	
<body>
	<div id="bloc_page">
	<!---------------------------- En-tête de la page ----------------------------->
		<header>
		<!---------------------------- Bannière ----------------------------->

			<?php include("Documents/Banniere.php"); ?>
		
		<!--------------------------- Menu ---------------------------------------------------->
		
		<?php include("Documents/Menu.php"); ?>
		</header>
		
		
		<!---------------------------- Zone de l'image d'accueil  ----------------------------->
		
		<?php include("Documents/News.php"); ?>
		

	</div>	
	
	
	<!---------------------------- Contenu de la page  ----------------------------->
	
	
	
	<div id="bloc_page2">
	
		<section id="art_princ">
		
			<aside id="asid_nav">
			
			
			
				<div class="titre_coté">
					Admission
				</div>
				<img src="Images/bar.png" />
		
				
				<UL>
					<LI> <a href="#Acces_M1" class="liens_nav"> Accès en M1 </a>
					<LI> <a href="#Acces_M2" class="liens_nav"> Accès en M2 </a>
				</UL>
			
			</aside>
		
			<article id="art">
				
				<h1 id="Acces_M1"> Accès en M1 </h1>
				
				<P> L’accès direct en M1 s’adresse aux étudiants français ou étrangers titulaires d'une Licence (Bac+3 - 180 ECTS) en économie, mathématiques ou gestion de l'université Paris-Dauphine, d'une autre université, d'un diplôme de grande école d'ingénieurs ou de commerce, de grand établissement reconnu équivalent.
				
				<P> Capacité d’accueil : 40 places en apprentissage
				
				<P> Les étudiants signent un contrat d’apprentissage de 2 ans dans la même entreprise. Ils bénéficient d’un accès direct en M2 sous réserve de validation des 60 crédits ECTS...
				
				<P> Recrutement sur dossier (admissibilité) et entretien oral (admission)
				
				<P> Le dépôt des candidatures est dématérialisé. Rendez-vous sur le site internet de dauphine pour plus d'informations sur le calendrier des candidatures et les démarches:</P>
				<P><a href="https://www.dauphine.fr/fr/formations-et-diplomes/candidatures/calendrier-candidatures-mso.html" class="liens" target="_blank">https://www.dauphine.fr/fr/formations-et-diplomes/candidatures/calendrier-candidatures-mso.html</a> 
				
				
				<h1 id="Acces_M2"style="margin-top:2em"> Accès en M2 </h1>
				
				<P> L’accès en M2 est ouvert aux étudiants français ou étrangers ayant validé le M1 Economie et Ingénierie Financière de l’université ou un autre M1 en économie, gestion, mathématiques, de l'université Paris-Dauphine, ou d'un autre établissement. 

				<P> Capacité d’accueil : 80 places au maximum dont 60 places en apprentissage et 20 places pour les étudiants en formation initiale ou en formation continue. 
				
				<P> Les étudiants ayant plus de 26 ans peuvent signer un contrat de professionnalisation. Ils s’inscrivent alors en formation continue mais ne paient les droits d’inscription car la formation est financée par les entreprises.
				<P> Recrutement sur dossier (admissibilité) et entretien oral (admission)
				<P> Le dépôt des candidatures est dématérialisé. Rendez-vous sur le site internet de dauphine pour plus d'informations sur le calendrier des candidatures et les démarches:</P>
				<a href="https://www.dauphine.fr/fr/formations-et-diplomes/candidatures/calendrier-candidatures-mso.html" class="liens" target="_blank">https://www.dauphine.fr/fr/formations-et-diplomes/candidatures/calendrier-candidatures-mso.html</a> 
											
				
			</article>
			
		</section>

	
	
</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>

</footer>



</html>


