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
					Association
				</div>
				<img src="Images/bar.png" />
		
				
				<UL>
                    <LI> <a href="Association.php#Mot de l'asso" class="liens_nav"> Mot de l'asso </a></LI>
				</UL>
			
			</aside>
		
			<article id="art">
				
				<h1 id="Mot de l'asso"> Mot de l'asso </h1>
				
                <P> <B>L’association RELIEF souhaite la bienvenue à tous les étudiants (ou futurs étudiants) du Master IEF !</B></P>

				<P> L’association participe activement à la vie étudiante du Master 272. 
                    <br /> Gérée par les étudiants et renouvelée chaque année, elle cherche à promouvoir l’image du Master en organisant un ensemble d’événements à la fois professionnels et festifs.</P>
                    <P> La dynamique de l’association passe notamment par les réseaux sociaux (Linkedin, Twitter, Facebook…) ce qui permet une communication des plus rapides et efficaces.</P>
                    <P> Parmi les nombreux événements organisés, on recense : </P>
					
					<UL>				
						<LI> la conférence annuelle du Master </LI>
						<LI> la mise à jour du réseau étudiant </LI>
						<LI> le « bar de bienvenue » des nouveaux étudiants </LI>
						<LI> les after-works  étudiants 272 </LI>
						<LI> le voyage du Master </LI>
						<LI> la maintenance de ce site </LI>
						<LI> l’élaboration des polos étudiants… </LI>
					</UL>

				

				
			</article>
			
			
			
		
		
		
		</section>

    </div>
	
</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>
	
</footer>



</html>


