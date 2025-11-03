<head>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

   <style>
      .sidebar-nav li a {
         display: flex;
         align-items: center;
      }
      .sidebar-nav li a .fa-stack {
         margin-right: 10px;
      }
      .sidebar-nav li.active a {
         background-color: #007bff;
         color: white;
      }
      .sidebar-nav li.active a .fa-stack {
         color: white;
      }
      .sidebar-logo img {
         max-width: 120px;
         height: 80px;
         border-radius: 8px;
      margin-left: -100px; /* Déplace légèrement à gauche */
      }
      .sidebar-logo a {
         display: inline-block;
      }

   </style>
</head>

   <body>
      <div class="w-100" id="wrapper">
         <!-- Sidebar -->
         <div id="sidebar-wrapper">
            <ul class="sidebar-nav nav-pills nav-stacked w-100" id="menu">
               
               <!-- Logo en haut de la sidebar -->
               <div class="sidebar-logo text-center my-3">
                  <a href="{{ route('home') }}">
                        <img src="{{ asset('images/nasute_logo.jpg') }}" alt="Logo" width="120" class="img-fluid">
                  </a>
               </div>
            
               <!-- Dashboard -->
               <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                  <a href="{{ route('dashboard') }}">
                        <span class="fa-stack fa-lg pull-left">
                           <i class="fa fa-dashboard fa-stack-1x"></i>
                        </span> 
                        Dashboard
                     </a>
                  </li>
                  
                  <li>
                     <a href="{{ route('stock.index') }}">
                           <span class="fa-stack fa-lg pull-left">
                              <i class="fa fa-archive fa-stack-1x"></i>
                           </span> 
                           Stock
                     </a>
                  </li>
               <!-- Catégories -->
               <li class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">
                  <a href="{{ route('categories.index') }}">
                        <span class="fa-stack fa-lg pull-left">
                           <i class="fa fa-list fa-stack-1x"></i>
                        </span> 
                        Catégories
                  </a>
               </li>

               <!-- Produits -->
               <li class="{{ request()->routeIs('produits.index') ? 'active' : '' }}">
                  <a href="{{ route('produits.index') }}">
                        <span class="fa-stack fa-lg pull-left">
                           <i class="fa fa-cubes fa-stack-1x"></i>
                        </span> 
                        Produits
                  </a>
               </li>

               <!-- Devis -->
               <li class="{{ request()->routeIs('devis.index') ? 'active' : '' }}">
                  <a href="{{ route('devis.index') }}">
                     <span class="fa-stack fa-lg pull-left">
                        <i class="fa fa-file-text fa-stack-1x"></i>
                     </span> 
                     Devis
                  </a>
               </li>

               <!-- Bordereaux -->
               <li class="{{ request()->routeIs('bordereaux.index') ? 'active' : '' }}">
                  <a href="{{ route('bordereaux.index') }}">
                     <span class="fa-stack fa-lg pull-left">
                        <i class="fa fa-truck fa-stack-1x"></i>
                     </span> 
                     Bordereaux
                  </a>
               </li>

               <!-- Factures -->
               <li class="{{ request()->routeIs('factures.index') ? 'active' : '' }}">
                  <a href="{{ route('factures.index') }}">
                     <span class="fa-stack fa-lg pull-left">
                        <i class="fa fa-file-text fa-stack-1x"></i>
                     </span> 
                     Factures
                  </a>
               </li>
            </ul>
         </div>
      </div>
   </body>
</html>

<!-- Stock (affiché seulement sur produits.index et categories.index) -->
<!-- @if(request()->routeIs('produits.index') || request()->routeIs('categories.index'))
@endif -->