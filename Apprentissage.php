<!DOCTYPE html>
<html>
<head>
	
	<!---------------------------- Paramètres ----------------------------->
	<?php include("Documents/Param.php"); ?>

</head>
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
		
			<aside id="asid_nav">
			
			
			
				<div class="titre_coté">
					Apprentissage
				</div>
				<img src="Images/bar.png" />
		
				
				<UL>
                    <LI> <a href="Apprentissage.php#Atouts" class="liens_nav"> Les atouts de l'apprentissage </a></LI>
                    <LI> <a href="Apprentissage.php#Calendrier_pedagogique" class="liens_nav"> Le calendrier de l'alternance </a></LI>
                    <LI> <a href="Apprentissage.php#Cout_formation" class="liens_nav"> Coût de la formation </a></LI>
				</UL>
			
			</aside>
		
			<article id="art">
				
				En permettant de suivre l’ensemble de son cursus en régime d'apprentissage, le master 272 Ingénierie Economique souhaite procurer à ses étudiants un cadre où les enseignements académiques peuvent s'appuyer sur une expérience professionnelle significative et où l'activité professionnelle s'enrichit des enseignements académiques.
				
				
                <P style="margin-top:2em"><h1 id="Atouts"> Les atouts de l'apprentissage </h1></P>
				
				L'apprentissage est un régime d'alternance s'inscrivant dans un contrat de travail. Les atouts de l’apprentissage sont connus :
				
					<UL>				
						<LI> Le statut de salarié </LI>
						
						
                        <P style="margin-top:1em">L’apprenti reçoit un salaire correspondant à un pourcentage du SMIC calculé en fonction de son âge et de sa progression dans le cycle de formation. Dans la pratique, le salaire perçu par l’apprenti est plus élevé en raison des accords collectifs applicables dans les entreprises. Le salaire médian perçu par les apprentis du master approche 1200 euros net.</P>
						
						<LI> Le double tutorat  </LI>
						
                            <P style="margin-top:1em"> L’apprenti est encadré par un maître d’apprentissage et un tuteur à l’université. Le maître d’apprentissage est le responsable direct de l’apprenti au sein de l’entreprise. Il accompagne et forme l’apprenti. Le tuteur à l’université assure l’interface entre l’université, l’apprenti et l’entreprise. A deux reprises, le tuteur rend visite à l’apprenti sur son lieu de travail.</P>
						
						<LI> L'intégration dans l'entreprise  </LI>
						
                            <P style="margin-top:1em">Au cours de ces deux années d’apprentissage, l’apprenti a le temps de faire ses preuves et de devenir un membre de l’équipe à part entière. Il développe avec ces collègues de travail une relation qu’un stagiaire a rarement l’occasion de construire. </P>
						
					</UL>

                            <P style="margin-top:2em"><h1 id="Calendrier_pedagogique"> Le calendrier de l'alternance </h1></P>

				L’apprenti alterne des périodes de temps plein en entreprise, de temps plein à l’université et des périodes d’alternance en suivant le rythme 3 jours en entreprise (lundi, mardi, mercredi) et 2 jours à l'université. Au cours des deux années d’apprentissage, l’apprenti sera environ 12 mois à plein temps en entreprise, 8 mois en alternance et 4 mois à temps plein à l’université.
				
				
                            <P style="margin-top:2em"><h1 id="Cout_formation"> Coût de la formation </h1></P>
				
				Le coût de la formation des apprentis est financé par l’entreprise via la taxe d’apprentissage. Le montant est fixé par la Préfecture de région.
				
			</article>
			
			
			
		
		
		
		</section>

    </div>
	
</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>
	
</footer>



</html>


