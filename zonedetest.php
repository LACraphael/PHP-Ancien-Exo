   <!DOCTYPE html>
   <html lang="en">
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   </head>
   <body>
     <select name="menu_destination" onchange="document.location = this.options[this.selectedIndex].value;">
          <option value="http://www.monsite.net/accueil.html">Accueil</option>
          <option value="http://www.monsite.net/apropos.html">Qui sommes-nous ?</option>
          <option value="http://www.monsite.net/contact.html">Nous contacter</option>
          <option value="http://www.monsite.net/plan.html">Plan du site</option>
     </select>

     <input type="submit" value="Go" title="valider pour aller à la page sélectionnée" />

   </body>
   </html>
   
   
  