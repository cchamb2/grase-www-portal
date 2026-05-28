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

/* uamLogin.html.twig */
class __TwigTemplate_92f224bf62cd5a93e6cb829019ef5a34 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'navbar' => [$this, 'block_navbar'],
            'bodyclass' => [$this, 'block_bodyclass'],
            'body' => [$this, 'block_body'],
            'footer' => [$this, 'block_footer'],
            'javascripts' => [$this, 'block_javascripts'],
            'stylesheets' => [$this, 'block_stylesheets'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "uamLogin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "uamLogin.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "uamLogin.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
    public function block_navbar($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "navbar"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "navbar"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 6
    public function block_bodyclass($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "bodyclass"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "bodyclass"));

        echo "hold-transition login-page layout-footer-fixed";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 9
        echo "<div class=\"wrapper\">
    <div class=\"d-flex flex-column h-100  justify-content-center\">
        <div class=\"login-box d-flex align-items-center flex-column login-box-uam\">
            <div class=\"login-logo login-logo-uam\">
                <img src=\"";
        // line 13
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("build/images/grase_512.png"), "html", null, true);
        echo "\" height=\"100px\"/><br/><a><b>Grase</b>Hotspot</a>
            </div><!-- /.login-logo -->

            <!-- Voucher Error messages (not found, expired, etc) will be displayed using this variable - do not remove -->
            <div class=\"\" id=\"errormessages\" style=\"margin-top: 1em; max-width: 300px; text-align: center;\"></div>

            ";
        // line 19
        if ((isset($context["freeLoginEnabled"]) || array_key_exists("freeLoginEnabled", $context) ? $context["freeLoginEnabled"] : (function () { throw new RuntimeError('Variable "freeLoginEnabled" does not exist.', 19, $this->source); })())) {
            // line 20
            echo "            <div class=\"card\" id=\"tosaccept\">
                <div class=\"card-header\">
                    <h3 class=\"card-title text-center\">";
            // line 22
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Free Login", [], "messages");
            echo "</h3>
                </div>
                <div class=\"login-box-body card-body\">
                    <form id=\"tosaccept_form\">
                        <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">";
            // line 26
            echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Free Login", [], "messages");
            echo "</button>
                    </form>


                    ";
            // line 41
            echo "
                </div><!-- /.login-box-body -->
            </div>
            ";
        }
        // line 45
        echo "            <div class=\"card\" id=\"loginform\">
                <div class=\"card-header\">
                    <h3 class=\"card-title text-center\">";
        // line 47
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Voucher Login", [], "messages");
        echo "</h3>
                </div>
                <div class=\"login-box-body card-body\">
                    <form id=\"loginform_form\">
                        <div class=\"form-group has-feedback\">
                            <input type=\"text\" class=\"form-control\" placeholder=\"";
        // line 52
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Username", [], "messages");
        echo "\" id=\"username\" name=\"username\" required autofocus />
                            <span class=\"glyphicon glyphicon-envelope form-control-feedback\"></span>
                        </div>
                        <div class=\"form-group has-feedback\">
                            <input type=\"password\" class=\"form-control\" placeholder=\"";
        // line 56
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Password", [], "messages");
        echo "\"  id=\"password\" name=\"password\" required/>
                            <span class=\"glyphicon glyphicon-lock form-control-feedback\"></span>
                        </div>
                        <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">";
        // line 59
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Login", [], "messages");
        echo "</button>

                    </form>
                    ";
        // line 73
        echo "
                </div><!-- /.login-box-body -->
            </div>
            <div id=\"loading\" style=\"display: none\">
                <div class=\"d-flex align-items-center flex-column\">

                <progress class=\"pure-material-progress-circular\"></progress><br/> ";
        // line 79
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Attempting Login...", [], "messages");
        // line 80
        echo "                </div>
            </div>
            <div class=\"card\" id=\"loggedin\" style=\"display: none;\">
                <div class=\"card-body\">
                    <div id=\"loggedinuserName\" style=\"display: none\"></div>
                    <div id=\"sessionTimeout\" style=\"display: none\"></div>
                    <div id=\"sessionMaxTotalOctets\" style=\"display: none\"></div>
                    ";
        // line 88
        echo "                    <br/><a class=\"btn btn-danger\" href=\"http://1.0.0.0\" id=\"logofflink\">";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Logout", [], "messages");
        echo "</a>
                    <a href=\"";
        // line 89
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("grase_uam_login");
        echo "\" class=\"btn btn-success\" target=\"grase_uam\" id='statuslink' style=\"display: none;\">";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Open Status Window", [], "messages");
        echo " <i class=\"fa fa-external-link\"></i></a>
                </div>

            </div>

            <!-- Support links box -->
            <div>
                <a href=\"";
        // line 96
        echo twig_escape_filter($this->env, (isset($context["supportContactLink"]) || array_key_exists("supportContactLink", $context) ? $context["supportContactLink"] : (function () { throw new RuntimeError('Variable "supportContactLink" does not exist.', 96, $this->source); })()), "html", null, true);
        echo "\">";
        echo twig_escape_filter($this->env, (isset($context["supportContactName"]) || array_key_exists("supportContactName", $context) ? $context["supportContactName"] : (function () { throw new RuntimeError('Variable "supportContactName" does not exist.', 96, $this->source); })()), "html", null, true);
        echo "</a> | <a href=\"";
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("grase_radmin_homepage");
        echo "\">";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Admin Login", [], "messages");
        echo "</a>
            </div>
        </div>

        <!-- Div to allow the fixed footer to work on small screens -->
        <div style=\"padding: 1rem\">&nbsp;</div>

        ";
        // line 103
        $this->displayBlock('footer', $context, $blocks);
        // line 104
        echo "
        ";
        // line 105
        $this->displayBlock('javascripts', $context, $blocks);
        // line 108
        echo "    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 103
    public function block_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        $this->displayParentBlock("footer", $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 105
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 106
        echo "            ";
        echo $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackScriptTags("uam");
        echo "
        ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 113
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 114
        $this->displayParentBlock("stylesheets", $context, $blocks);
        echo "
    <style>
        .main-footer {
            margin-left: 0;
            flex-shrink: 0;
        }
        .login-box {
            flex: 1 0 auto;
        }
        html, body {
            height: 100%;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "uamLogin.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  305 => 114,  295 => 113,  282 => 106,  272 => 105,  253 => 103,  241 => 108,  239 => 105,  236 => 104,  234 => 103,  218 => 96,  206 => 89,  201 => 88,  192 => 80,  190 => 79,  182 => 73,  176 => 59,  170 => 56,  163 => 52,  155 => 47,  151 => 45,  145 => 41,  138 => 26,  131 => 22,  127 => 20,  125 => 19,  116 => 13,  110 => 9,  100 => 8,  81 => 6,  63 => 4,  40 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}


{% block navbar %}{% endblock %}

{% block bodyclass %}hold-transition login-page layout-footer-fixed{% endblock %}

{% block body %}
<div class=\"wrapper\">
    <div class=\"d-flex flex-column h-100  justify-content-center\">
        <div class=\"login-box d-flex align-items-center flex-column login-box-uam\">
            <div class=\"login-logo login-logo-uam\">
                <img src=\"{{ asset('build/images/grase_512.png') }}\" height=\"100px\"/><br/><a><b>Grase</b>Hotspot</a>
            </div><!-- /.login-logo -->

            <!-- Voucher Error messages (not found, expired, etc) will be displayed using this variable - do not remove -->
            <div class=\"\" id=\"errormessages\" style=\"margin-top: 1em; max-width: 300px; text-align: center;\"></div>

            {% if freeLoginEnabled %}
            <div class=\"card\" id=\"tosaccept\">
                <div class=\"card-header\">
                    <h3 class=\"card-title text-center\">{% trans %}Free Login{% endtrans %}</h3>
                </div>
                <div class=\"login-box-body card-body\">
                    <form id=\"tosaccept_form\">
                        <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">{% trans %}Free Login{% endtrans %}</button>
                    </form>


                    {#

                    <div class=\"social-auth-links text-center\">
                        <p>- OR -</p>
                        <a href=\"#\" class=\"btn btn-block btn-social btn-facebook btn-flat\"><i class=\"fa fa-facebook\"></i> Sign in using Facebook</a>
                        <a href=\"#\" class=\"btn btn-block btn-social btn-google-plus btn-flat\"><i class=\"fa fa-google-plus\"></i> Sign in using Google+</a>
                    </div><!-- /.social-auth-links -->

                    <a href=\"#\">I forgot my password</a><br>
                    <a href=\"register.html\" class=\"text-center\">Register a new membership</a>
                    #}

                </div><!-- /.login-box-body -->
            </div>
            {% endif %}
            <div class=\"card\" id=\"loginform\">
                <div class=\"card-header\">
                    <h3 class=\"card-title text-center\">{% trans %}Voucher Login{% endtrans %}</h3>
                </div>
                <div class=\"login-box-body card-body\">
                    <form id=\"loginform_form\">
                        <div class=\"form-group has-feedback\">
                            <input type=\"text\" class=\"form-control\" placeholder=\"{% trans %}Username{% endtrans %}\" id=\"username\" name=\"username\" required autofocus />
                            <span class=\"glyphicon glyphicon-envelope form-control-feedback\"></span>
                        </div>
                        <div class=\"form-group has-feedback\">
                            <input type=\"password\" class=\"form-control\" placeholder=\"{% trans %}Password{% endtrans %}\"  id=\"password\" name=\"password\" required/>
                            <span class=\"glyphicon glyphicon-lock form-control-feedback\"></span>
                        </div>
                        <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">{% trans %}Login{% endtrans %}</button>

                    </form>
                    {#

                    <div class=\"social-auth-links text-center\">
                        <p>- OR -</p>
                        <a href=\"#\" class=\"btn btn-block btn-social btn-facebook btn-flat\"><i class=\"fa fa-facebook\"></i> Sign in using Facebook</a>
                        <a href=\"#\" class=\"btn btn-block btn-social btn-google-plus btn-flat\"><i class=\"fa fa-google-plus\"></i> Sign in using Google+</a>
                    </div><!-- /.social-auth-links -->

                    <a href=\"#\">I forgot my password</a><br>
                    <a href=\"register.html\" class=\"text-center\">Register a new membership</a>
                    #}

                </div><!-- /.login-box-body -->
            </div>
            <div id=\"loading\" style=\"display: none\">
                <div class=\"d-flex align-items-center flex-column\">

                <progress class=\"pure-material-progress-circular\"></progress><br/> {% trans %}Attempting Login...{% endtrans %}
                </div>
            </div>
            <div class=\"card\" id=\"loggedin\" style=\"display: none;\">
                <div class=\"card-body\">
                    <div id=\"loggedinuserName\" style=\"display: none\"></div>
                    <div id=\"sessionTimeout\" style=\"display: none\"></div>
                    <div id=\"sessionMaxTotalOctets\" style=\"display: none\"></div>
                    {# This is a default logout link, it should be replaced by JS from the JSON responses we get after login #}
                    <br/><a class=\"btn btn-danger\" href=\"http://1.0.0.0\" id=\"logofflink\">{% trans %}Logout{% endtrans %}</a>
                    <a href=\"{{ path('grase_uam_login') }}\" class=\"btn btn-success\" target=\"grase_uam\" id='statuslink' style=\"display: none;\">{% trans %}Open Status Window{% endtrans %} <i class=\"fa fa-external-link\"></i></a>
                </div>

            </div>

            <!-- Support links box -->
            <div>
                <a href=\"{{ supportContactLink }}\">{{ supportContactName }}</a> | <a href=\"{{ path('grase_radmin_homepage') }}\">{% trans %}Admin Login{% endtrans %}</a>
            </div>
        </div>

        <!-- Div to allow the fixed footer to work on small screens -->
        <div style=\"padding: 1rem\">&nbsp;</div>

        {% block footer %}{{ parent() }}{% endblock %}

        {% block javascripts %}
            {{ encore_entry_script_tags('uam') }}
        {% endblock %}
    </div>
</div>
{% endblock %}


{% block stylesheets %}
{{ parent() }}
    <style>
        .main-footer {
            margin-left: 0;
            flex-shrink: 0;
        }
        .login-box {
            flex: 1 0 auto;
        }
        html, body {
            height: 100%;
        }
    </style>
{% endblock %}
", "uamLogin.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/uamLogin.html.twig");
    }
}
