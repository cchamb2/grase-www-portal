<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* base.html.twig */
class __TwigTemplate_8c0dc2aaaf73469b4000eef0031a1560 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'bodyclass' => [$this, 'block_bodyclass'],
            'body' => [$this, 'block_body'],
            'navbar' => [$this, 'block_navbar'],
            'sidebar' => [$this, 'block_sidebar'],
            'page_content_wrapper' => [$this, 'block_page_content_wrapper'],
            'footer' => [$this, 'block_footer'],
            'footer_extra' => [$this, 'block_footer_extra'],
            'javascripts' => [$this, 'block_javascripts'],
            'javascripts_inline' => [$this, 'block_javascripts_inline'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        echo "<!DOCTYPE html>
<html lang=\"";
        // line 2
        echo twig_escape_filter($this->env, (($__internal_compile_0 = twig_split_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 2), "locale", [], "any", false, false, false, 2), "_")) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "html", null, true);
        echo "\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 5
        $this->displayBlock('title', $context, $blocks);
        echo "</title>
    ";
        // line 6
        $this->displayBlock('stylesheets', $context, $blocks);
        // line 10
        echo "    <meta name=\"theme-color\" content=\"#ffffff\">
    <link rel=\"icon\" href=\"";
        // line 11
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/grase.svg"), "html", null, true);
        echo "\">
    <link rel=\"mask-icon\" href=\"";
        // line 12
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/safari-pinned-tab.svg"), "html", null, true);
        echo "\" color=\"#5bbad5\">
    <link rel=\"apple-touch-icon\" href=\"";
        // line 13
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/apple-touch-icon.png"), "html", null, true);
        echo "\">



</head>
<body class=\"";
        // line 18
        $this->displayBlock('bodyclass', $context, $blocks);
        echo "\">
";
        // line 19
        $this->displayBlock('body', $context, $blocks);
        // line 119
        echo "
</body>
</html>
";
    }

    // line 5
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        echo "Welcome!";
    }

    // line 6
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 7
        echo "        ";
        // line 8
        echo "        ";
        echo $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("app");
        echo "
    ";
    }

    // line 18
    public function block_bodyclass($context, array $blocks = [])
    {
        $macros = $this->macros;
        echo "hold-transition sidebar-mini layout-fixed";
    }

    // line 19
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 20
        echo "    <div class=\"wrapper\">
        ";
        // line 21
        $this->displayBlock('navbar', $context, $blocks);
        // line 90
        echo "
        <!-- Main Sidebar Block -->
        ";
        // line 92
        $this->displayBlock('sidebar', $context, $blocks);
        // line 93
        echo "
        <!-- Content Wrapper. Contains page content -->
        <div class=\"content-wrapper px-4 py-2\">
            ";
        // line 96
        $this->displayBlock('page_content_wrapper', $context, $blocks);
        // line 97
        echo "        </div>

        ";
        // line 99
        $this->displayBlock('footer', $context, $blocks);
        // line 109
        echo "
        ";
        // line 110
        $this->displayBlock('javascripts', $context, $blocks);
        // line 115
        echo "        ";
        $this->displayBlock('javascripts_inline', $context, $blocks);
        // line 117
        echo "    </div>
";
    }

    // line 21
    public function block_navbar($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 22
        echo "            <!-- Navbar -->
            <nav class=\"main-header navbar navbar-expand navbar-white navbar-light\">
                <!-- Left navbar links -->
                <ul class=\"navbar-nav\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" data-widget=\"pushmenu\" href=\"#\"><i class=\"fas fa-bars\"></i></a>
                    </li>
                    <li class=\"nav-item d-none d-sm-inline-block\">
                        <a href=\"";
        // line 30
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("grase_radmin_homepage");
        echo "\" class=\"nav-link\">Home</a>
                    </li>
                    <li class=\"nav-item d-none d-sm-inline-block\">
                        <a href=\"#\" class=\"nav-link\">Contact</a>
                    </li>
                </ul>

                <!-- SEARCH FORM -->
                <form class=\"form-inline ml-3\" method=\"post\" action=\"";
        // line 38
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("grase_global_search");
        echo "\">
                    <div class=\"input-group input-group-sm\">
                        <input name=\"search\" class=\"form-control form-control-navbar\" type=\"search\" placeholder=\"Search\"
                               aria-label=\"Search\" value=\"";
        // line 41
        echo twig_escape_filter($this->env, ((array_key_exists("searchTerm", $context)) ? (_twig_default_filter(($context["searchTerm"] ?? null), "")) : ("")), "html", null, true);
        echo "\">
                        <div class=\"input-group-append\">
                            <button class=\"btn btn-navbar\" type=\"submit\">
                                <i class=\"fas fa-search\"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Right navbar links -->
                <ul class=\"navbar-nav ml-auto\">
                    <!-- Notifications Dropdown Menu -->
                    ";
        // line 86
        echo "                </ul>
            </nav>
            <!-- /.navbar -->
        ";
    }

    // line 92
    public function block_sidebar($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    // line 96
    public function block_page_content_wrapper($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    // line 99
    public function block_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 100
        echo "            <footer class=\"main-footer text-center\">
                <div class=\"float-left d-none d-sm-inline-block\"><strong>";
        // line 101
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Copyright", [], "messages");
        echo " © 2008-";
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, "now", "Y"), "html", null, true);
        echo " <a
                            href=\"https://grasehotspot.org\">Timothy White - GraseHotspot.org</a>.</strong></div>
                <span>";
        // line 103
        $this->displayBlock('footer_extra', $context, $blocks);
        echo "</span>
                <div class=\"float-right d-none d-sm-inline-block\">
                    <b>";
        // line 105
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Version", [], "messages");
        echo "</b> ";
        echo "0.0.0-dev";
        echo "
                </div>
            </footer>
        ";
    }

    // line 103
    public function block_footer_extra($context, array $blocks = [])
    {
        $macros = $this->macros;
    }

    // line 110
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 111
        echo "            ";
        echo $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackScriptTags("app");
        echo "
            <script src=\"";
        // line 112
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("bundles/fosjsrouting/js/router.min.js"), "html", null, true);
        echo "\"></script>
            <script src=\"";
        // line 113
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("fos_js_routing_js", ["callback" => "fos.Router.setData"]);
        echo "\"></script>
        ";
    }

    // line 115
    public function block_javascripts_inline($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 116
        echo "        ";
    }

    public function getTemplateName()
    {
        return "base.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  286 => 116,  282 => 115,  276 => 113,  272 => 112,  267 => 111,  263 => 110,  257 => 103,  247 => 105,  242 => 103,  235 => 101,  232 => 100,  228 => 99,  222 => 96,  216 => 92,  209 => 86,  194 => 41,  188 => 38,  177 => 30,  167 => 22,  163 => 21,  158 => 117,  155 => 115,  153 => 110,  150 => 109,  148 => 99,  144 => 97,  142 => 96,  137 => 93,  135 => 92,  131 => 90,  129 => 21,  126 => 20,  122 => 19,  115 => 18,  108 => 8,  106 => 7,  102 => 6,  95 => 5,  88 => 119,  86 => 19,  82 => 18,  74 => 13,  70 => 12,  66 => 11,  63 => 10,  61 => 6,  57 => 5,  51 => 2,  48 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "base.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/base.html.twig");
    }
}
