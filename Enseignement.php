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
					<LI> <a href="Enseignement.php#Credo_pedagogique" class="liens_nav"> Crédo pédagogique </a>
					<LI> <a href="Enseignement.php#Projets_M2"  class="liens_nav"> Quelques exemples de projets réalisés en M2  </a>
					<LI> <a href="Enseignement_M1.php#M1" class="liens_nav"> Première année (M1) </a>
					<LI> <a href="Enseignement_M2.php#M2" class="liens_nav"> Deuxième année (M2) </a>
				</UL>
			
			</aside>
		
			<article id="art">
				
				<h1 id="Credo_pedagogique"> Crédo pédagogique </h1>
				
					<P> Le cœur de la formation réside dans l’utilisation combinée des informations économiques et financières (Bloomberg, Reuters), des outils informatiques professionnels (VBA, SQL, Python, C#, C++, Matlab, R), et des méthodes de la finance. Ce crédo pédagogique adopté dès la 3ème année de la licence d’économie de Dauphine, se concrétise par la réalisation d’un grand nombre de projets professionnels inspirés des problématiques rencontrées par les institutions financières et les entreprises.
					
					<div id="organigramme_div">
						<img src="Images/Graphique_software.png" id="organigramme_div"/>
					</div>
					
					<P> Deux objectifs :
					
					<UL>
						<LI> consolider les connaissances académiques en les connectant rapidement aux savoirs faire professionnels; </LI>
						<LI> faciliter l’insertion des étudiants dans les entreprises. </LI>
					</UL>
					
					
				<h1 id="Projets_M2" style="margin-top:3em"> Quelques exemples de projets réalisés en M2 </h1>
				
					<P style="margin-top:2em"> <B> CFA Insitute Research Challenge </B>
					<P> Le CFA Institue organise chaque année un concours national et international d’analyse financière «sell-side ». Chaque équipe doit produire tout d’abord un rapport écrit qui sera ensuite soutenu à l’oral par les quatre équipes finalistes. Ce concours très exigeant est très formateur pour les étudiants sélectionnés. En 2015, l’équipe du master IEF est arrivée en finale France.
					
					<P style="margin-top:2em"> <B> Lean Six Sigma </B>
					<P> La méthode Lean Six Sigma est une méthode utilisée pour optimiser la performance dans les entreprises. Dans le cadre de ce cours animé par des consultants de la société Equinox-Cognizant, les étudiants analysent des processus internes à l’Université Paris Dauphine. Les processus étudiés sont choisis par la Cellule d’Aide au Pilotage de Dauphine en liaison avec la Direction Générale des Services.
					
					
					<P style="margin-top:2em"> <B> Produits dérivés et simulations Monte Carlo </B>
					
					<P> Le cours de produits dérivés aboutit à la création d’un pricer sous VBA d’options européennes, américaines, digitales et lookback selon les modèles Cox Ross Rubinstein et de Black Scholes. Le pricer permet également le calcul des différentes grecques. Le cours de simulations de Monte Carlo, complémentaire, permet d'améliorer le pricer de ces options, et autorise le pricing des options asiatiques à l'aide de simulations.

					<P style="margin-top:2em"> <B> Projets en C++ ou C# </B>

					<P> Les cours de C++ et de C# permettent aux étudiants de réaliser un projet libre autour de la finance quantitative :
					
					<UL>
						<LI> arbitrage statistiques par la méthode de cointégration entre deux séries temporelles,  </LI>
						<LI> simulations Monte Carlo, </LI>
						<LI> pricer d’options dans un modèle de Heston, </LI>
						<LI> pricer d’option dans le cadre d’un modèle Vanna Volga, </LI>
						<LI> calcul d’indicateurs de risques (Value at Risk, Conditionnal VaR),</LI>
						<LI> etc.</LI>
					</UL>
					
			</article>
			
		
		
		</section>

	
	
</body>

<!-- Pied de page -->

<footer>

	<?php include("Documents/Pied_page.php"); ?>

</footer>



</html>


