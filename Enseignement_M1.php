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
					Enseignement
				</div>
				<img src="Images/bar.png" />
		
				<UL>
                    <LI> <a href="Enseignement.php#Credo_pedagogique" class="liens_nav"> Crédo pédagogique </a></LI>
                        <LI> <a href="Enseignement_M1.php#M1" class="liens_nav"> Première année (M1) </a></LI>
						<UL>
                            <LI> <a href="Enseignement_M1.php#Formation_Apprentissage" class="liens_nav"> Formation Apprentissage</a></LI>
                                <LI> <a href="Enseignement_M1.php#Formation_Initiale" class="liens_nav"> Formation Initiale</a></LI>
						</UL>
                        <LI> <a href="Enseignement_M2.php#M2" class="liens_nav"> Deuxième année (M2)  </a></LI>
				</UL>
			
			</aside>
		
			<article id="art">
				
				<h1 id="M1"> Première année (M1) </h1>
				
                <P> Les étudiants suivent des enseignements obligatoires puis choisissent la majeure finance de marché ou la majeure finance d’entreprise. Cette orientation n’est pas définitive. L’étudiant pourra ajuster son orientation en deuxième année en suivant des cours de niveau intermédiaire en finance de marché et en finance d’entreprise.</P>

                <P> L’UE application professionnelle valorise l’apprentissage. La note de cette UE est la moyenne de notes : évaluation du travail en entreprise par le maître d’apprentissage, évaluation du mémoire d’apprentissage par le tuteur université et évaluation de la soutenance par le jury.</P>
					
                <P style="margin-top:2em"><h1 id="Formation_Apprentissage"> Formation Apprentissage</h1></P>				
                    <P style="margin-top:1em"><h1> <B> Semestre 1 </B> </h1></P>
				
				<table>
					<thead>
                        <tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Applications professionnelles</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Anglais</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Econométrie</td><td class="Enseignant"> <a href="https://sites.google.com/site/yannicklepen/yannick" class="liens" target="_blank"> Yannick Le Pen</a></td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Macroéconomie </td><td class="Enseignant"><a href="http://chairgovreg.fondation-dauphine.fr/fr/anne-epaulard" class="liens" target="_blank"> Anne Epaulard</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Gestion de portefeuille</td><td class="Enseignant"><a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/philippe-bernard.html" class="liens" target="_blank"> Philippe Bernard</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Produits dérivés</td><td class="Enseignant"><a href="http://www.jeromemathis.fr/" class="liens" target="_blank"> Jérôme Mathis</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Calcul stochastique</td><td class="Enseignant"><a href="http://www.jeromemathis.fr/" class="liens" target="_blank"> Jérôme Mathis</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Diagnostic financier des entreprises</td><td class="Enseignant"><a href="https://www.linkedin.com/in/herv%C3%A9-de-mones-d-elbouix-123b4018/" class="liens" target="_blank"> Hervé de Mones</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Informatique appliquée la finance</td><td class="Enseignant">4 intervenants</td><td class="ECTS">3</td></tr>
					</tbody>
				</table>
				
                    <P style="margin-top:1em"><h1> <B> Semestre 2 </B> </h1></P>

                    <P style="margin-top:2em"> <B>Majeure Finance de Marché</B></P>
			
				<table>
					<thead>
                        <tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Applications professionnelles</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Microéconomie</td><td class="Enseignant">  <a href="https://sites.google.com/site/franckbiendauphine/" class="liens" target="_blank"> Franck Bien</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Applications financières en python</td><td class="Enseignant"><a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/sylvain-benoit.html" class="liens" target="_blank"> Sylvain Benoit</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Gestion des risques </td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Introduction à Matlab</td><td class="Enseignant"><a href="https://www.dauphine.fr/fr/recherche/enseignants/detail-cv/profile/kevin-beaubrun-diant.html" class="liens" target="_blank"> Kevin Beaubrun, </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">UE mémoire</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
					</tbody>
					<thead>
                        <tr><td class="Cours">Cours Optionnel</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Analyse factorielle de la performance avec Matlab</td><td class="Enseignant"><a href="https://sites.google.com/site/yannicklepen/yannick" class="liens" target="_blank"> Yannick Le Pen</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Modelisation des risques financiers avec Maltab</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Applications financières en R</td><td class="Enseignant"><a href="https://www.linkedin.com/in/mabrouk-chetouane/?originalSubdomain=fr" class="liens" target="_blank"> Mabrouk Chetouane </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Introduction à C#  </td><td class="Enseignant"> Mohamed Kadda </td><td class="ECTS">3</td></tr>
					</tbody>
				</table>

                    <P style="margin-top:2em"> <B> Majeure Finance d'entreprise  </B></P>

				<table>
					<thead>
                        <tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Applications professionnelles</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Microéconomie</td><td class="Enseignant">  <a href="https://sites.google.com/site/franckbiendauphine/" class="liens" target="_blank"> Franck Bien</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Evaluation d'entreprise</td><td class="Enseignant">Stéphanie Abboud, <a href="https://www.linkedin.com/in/herv%C3%A9-de-mones-d-elbouix-123b4018/" class="liens" target="_blank"> Hervé de Mones</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Modelisation financière </td><td class="Enseignant">Hugo Gervais </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Contrôle de gestion stratégique</td><td class="Enseignant"><a href="https://drm.dauphine.fr/fr/drm/membres/detail-cv/profile/didier-bensadon.html" class="liens" target="_blank"> Didier Bensadon </a> </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Théorie de la finance d'entreprise</td><td class="Enseignant"><a href="https://sites.google.com/site/fredericlossdauphine/" class="liens" target="_blank"> Frederic Loss</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Droit des sociétés</td><td class="Enseignant"><a href=https://www.linkedin.com/in/bien-fabrice-bb17a169/?originalSubdomain=fr class="liens" target="_blank"> Fabrice Bien</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">UE mémoire</td><td class="Enseignant"></td><td class="ECTS">3</td></tr>
					</tbody>
				</table>

                    <P style="margin-top:2em"><h1 id="Formation_Initiale"> Formation Initiale</h1></P>			
                    <P style="margin-top:1em"><h1> <B> Semestre 1 </B>  </h1></P>
				<table>
					<thead>
						<tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td><tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Anglais</td><td class="Enseignant">  <a href="http://dauphine.academia.edu/DeirdreGilfedder" class="liens" target="_blank"> Deirdre Gilfedder</a> </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Econométrie</td><td class="Enseignant"> <a href="https://sites.google.com/site/yannicklepen/yannick" class="liens" target="_blank"> Yannick Le Pen, </a><a href="https://sites.google.com/site/mariebessec/home" class="liens" target="_blank"> Marie Bessec</a></td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Macroéconomie </td><td class="Enseignant"><a href="http://chairgovreg.fondation-dauphine.fr/fr/anne-epaulard" class="liens" target="_blank"> Anne Epaulard</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Economie de l'énergie et de l'environnement I</td><td class="Enseignant"> <a href="https://masterefc.dauphine.fr/fr/enseignement/equipe-pedagogique/sophie-meritet.html" class="liens" target="_blank"> Sophie Meritet, </a><a href="https://www.cgemp.dauphine.fr/fr/lequipe/enseignants-chercheurs/stephanie-monjon.html" class="liens" target="_blank"> Stéphanie Monjon </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Gestion de portefeuille</td><td class="Enseignant"><a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/philippe-bernard.html" class="liens" target="_blank"> Philippe Bernard</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Produits dérivés</td><td class="Enseignant"><a href="http://www.jeromemathis.fr/" class="liens" target="_blank"> Jérôme Mathis</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Calcul stochastique</td><td class="Enseignant"><a href="http://www.jeromemathis.fr/" class="liens" target="_blank"> Jérôme Mathis</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Diagnostic financier des entreprises</td><td class="Enseignant"><a href="https://www.linkedin.com/in/herv%C3%A9-de-mones-d-elbouix-123b4018/" class="liens" target="_blank"> Hervé de Mones</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Informatique appliquée la finance</td><td class="Enseignant">4 intervenants</td><td class="ECTS">3</td></tr>
					</tbody>
				</table>

                    <P style="margin-top:2em"> <B> Majeure Finance de Marché  </B></P>
				<table>
					<thead>
                        <tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Economie de l'énergie et de l'environnement II</td><td class="Enseignant"> <a href="https://cgemp.dauphine.fr/fr/lequipe/enseignants-chercheurs/anna-cretti.html" class="liens" target="_blank"> Ana Creti</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Microéconomie</td><td class="Enseignant">  <a href="https://sites.google.com/site/bertrandvilleneuvedauphine/" class="liens" target="_blank"> Bertrand Villeneuve</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Applications financières en python</td><td class="Enseignant"><a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/sylvain-benoit.html" class="liens" target="_blank"> Sylvain Benoit, </a> <a href="http://andras.niedermayer.ch/" class="liens" target="_blank"> Andras Niedermayer </a>  </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Gestion des risques </td><td class="Enseignant"><a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/sylvain-benoit.html" class="liens" target="_blank"> Sylvain Benoit, </a> <a href="http://vermandel.fr/enseignements/" class="liens" target="_blank"> Gauthier Vermandel </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Introduction à Matlab</td><td class="Enseignant"><a href="https://www.dauphine.fr/fr/recherche/enseignants/detail-cv/profile/kevin-beaubrun-diant.html" class="liens" target="_blank"> Kevin Beaubrun, </a> <a href="https://leda.dauphine.fr/membre/detail-cv.html?tx_sngprofiles_displayprofiles%5Bprofile%5D=1078&tx_sngprofiles_displayprofiles%5Baction%5D=show&tx_sngprofiles_displayprofiles%5Bcontroller%5D=Profile&cHash=db1648e810b76ca3744fc94d57182052" class="liens" target="_blank"> Audrey Desbonnet</a></td><td class="ECTS">3</td></tr>
						<tr><td class="Cours">UE mémoire</td><td class="Enseignant"></td><td class="ECTS">3</td><tr>
					</tbody>
					<thead>
                        <tr><td class="Cours">Cours Optionnel</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Analyse factorielle de la performance avec Matlab</td><td class="Enseignant"><a href="https://sites.google.com/site/yannicklepen/yannick" class="liens" target="_blank"> Yannick Le Pen</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Modelisation des risques financiers avec Maltab</td><td class="Enseignant"> <a href="https://www.dauphine.fr/en/research/enseignants/detail-cv/profile/sylvain-benoit.html" class="liens" target="_blank"> Sylvain Benoit, </a> <a href="http://vermandel.fr/enseignements/" class="liens" target="_blank"> Gauthier Vermandel </a> </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Applications financières en R</td><td class="Enseignant"><a href="https://www.linkedin.com/in/mabrouk-chetouane/?originalSubdomain=fr" class="liens" target="_blank"> Mabrouk Chetouane </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Introduction à C#  </td><td class="Enseignant"> Mohamed Kadda </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Financial crisis</td><td class="Enseignant"><a href="https://www.linkedin.com/in/vasumathi-vijayraghavan-b21a49112/?originalSubdomain=fr" class="liens" target="_blank"> Vasu Vijayraghavan </a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Monetary policy implementation  </td><td class="Enseignant"><a href="https://www.dauphine.fr/fr/recherche/enseignants/detail-cv/profile/mariana-rojas-breu.html" class="liens" target="_blank">Mariana Rojas Breu </a> </td><td class="ECTS">3</td></tr>
					</tbody>
				</table>

				<P style="margin-top:2em"> <B> Majeure Finance d'entreprise  </B>

				<table>
					<thead>
						<tr><td class="Cours">Cours</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td><tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Economie de l'énergie et de l'environnement II</td><td class="Enseignant"> <a href="https://cgemp.dauphine.fr/fr/lequipe/enseignants-chercheurs/anna-cretti.html" class="liens" target="_blank"> Ana Creti</a></td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Microéconomie</td><td class="Enseignant">  <a href="https://sites.google.com/site/bertrandvilleneuvedauphine/" class="liens" target="_blank"> Bertrand Villeneuve</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Evaluation d'entreprise</td><td class="Enseignant">Stéphanie Abboud, <a href="https://www.linkedin.com/in/herv%C3%A9-de-mones-d-elbouix-123b4018/" class="liens" target="_blank"> Hervé de Mones</a> </td><td class="ECTS">6</td></tr>
                        <tr><td class="Cours">Modelisation financière </td><td class="Enseignant">Hugo Gervais </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Contrôle de gestion stratégique</td><td class="Enseignant"><a href="https://drm.dauphine.fr/fr/drm/membres/detail-cv/profile/didier-bensadon.html" class="liens" target="_blank"> Didier Bensadon </a> </td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Droit des sociétés</td><td class="Enseignant"><a href="https://www.linkedin.com/in/bien-fabrice-bb17a169/?originalSubdomain=fr" class="liens" target="_blank"> Fabrice Bien</a></td><td class="ECTS">3</td></tr>
						<tr><td class="Cours">UE mémoire</td><td class="Enseignant"></td><td class="ECTS">3</td><tr>
					</tbody>
					<thead>
                        <tr><td class="Cours">Cours Optionnel</td><td class="Enseignant">Enseignant</td><td class="ECTS">ECTS</td></tr>
					</thead>
					<tbody>
                        <tr><td class="Cours">Intermediation financière</td><td class="Enseignant"> François Marini</td><td class="ECTS">3</td></tr>
                        <tr><td class="Cours">Théorie de la finance d'entreprise</td><td class="Enseignant"><a href="https://sites.google.com/site/fredericlossdauphine/" class="liens" target="_blank"> Frederic Loss</a></td><td class="ECTS">3</td></tr>
					</tbody>
				</table>
				
			</article>
		
		
		</section>
     
</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>

</footer>



</html>


