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

/* index.html.twig */
class __TwigTemplate_2465137ca8b1e74132e6f51ee29b6266 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'page_title' => [$this, 'block_page_title'],
            'page_subtitle' => [$this, 'block_page_subtitle'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'content_header' => [$this, 'block_content_header'],
            'content' => [$this, 'block_content'],
            'status_table' => [$this, 'block_status_table'],
            'netdata' => [$this, 'block_netdata'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "layout.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "index.html.twig"));

        $this->parent = $this->loadTemplate("layout.html.twig", "index.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    public function block_page_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        // line 4
        echo "    ";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.title", [], "messages");
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 7
    public function block_page_subtitle($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_subtitle"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_subtitle"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 10
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 11
        echo "    ";
        if ((isset($context["netdataEnabled"]) || array_key_exists("netdataEnabled", $context) ? $context["netdataEnabled"] : (function () { throw new RuntimeError('Variable "netdataEnabled" does not exist.', 11, $this->source); })())) {
            // line 12
            echo "    <script>var netdataNoBootstrap = true;</script>
    ";
            // line 14
            echo "    <script type=\"text/javascript\" src=\"http://localhost:19999/dashboard.js\"></script>
    ";
            // line 18
            echo "    ";
        }
        // line 19
        echo "    ";
        $this->displayParentBlock("stylesheets", $context, $blocks);
        echo "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 23
    public function block_content_header($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content_header"));

        // line 24
        echo "    <h1>";
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.title", [], "messages");
        echo "</h1>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 27
    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 28
        echo "    <div class=\"container-fluid\">
        <div class=\"row\">
            <div class=\"col-lg-6\">
                <div class=\"card\">
                    ";
        // line 32
        $this->displayBlock("status_table", $context, $blocks);
        echo "
                </div>
            </div>
            ";
        // line 35
        if ((isset($context["netdataEnabled"]) || array_key_exists("netdataEnabled", $context) ? $context["netdataEnabled"] : (function () { throw new RuntimeError('Variable "netdataEnabled" does not exist.', 35, $this->source); })())) {
            // line 36
            echo "            <div class=\"col-lg-6\">
                <div class=\"card\">
                    ";
            // line 38
            $this->displayBlock("netdata", $context, $blocks);
            echo "
                </div>
            </div>
            ";
        }
        // line 42
        echo "        </div>
    </div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 47
    public function block_status_table($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "status_table"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "status_table"));

        // line 48
        echo "    <div class=\"card-header\">
        <h3 class=\"card-title\">";
        // line 49
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.systeminfo.title", [], "messages");
        echo "</h3>
    </div>
    <div class=\"card-body p-0\">
    <table id=\"groupsTable\" class=\"table table-bordered table-hover\">
        <tbody>
        <tr>
            <th class=\"header\" colspan=\"3\">";
        // line 55
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.header.device_information", [], "messages");
        echo "</th>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 58
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.model_name", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 59
        echo twig_escape_filter($this->env, (isset($context["applicationName"]) || array_key_exists("applicationName", $context) ? $context["applicationName"] : (function () { throw new RuntimeError('Variable "applicationName" does not exist.', 59, $this->source); })()), "html", null, true);
        echo "</td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 63
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.hostname", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 64
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 64, $this->source); })()), "hostname", [], "any", false, false, false, 64), "html", null, true);
        echo "</td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 68
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.httpserver", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 69
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 69, $this->source); })()), "httpd", [], "any", false, false, false, 69), "software", [], "any", false, false, false, 69), "html", null, true);
        echo " via ";
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 69, $this->source); })()), "httpd", [], "any", false, false, false, 69), "gateway", [], "any", false, false, false, 69), "html", null, true);
        echo "</td>
        </tr>


        <tr>
            <td class=\"title\">";
        // line 74
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.uptime", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 75
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 75, $this->source); })()), "uptime", [], "any", false, false, false, 75), "html", null, true);
        echo "</td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 79
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.current_time", [], "messages");
        echo "</td>
            <td>";
        // line 80
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, "now", "r"), "html", null, true);
        echo "</td>
            <td></td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 85
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.hardware_version", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 86
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 86, $this->source); })()), "cpu", [], "any", false, false, false, 86), "model", [], "any", false, false, false, 86), "html", null, true);
        echo " @";
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 86, $this->source); })()), "cpu", [], "any", false, false, false, 86), "speed", [], "any", false, false, false, 86), "html", null, true);
        echo "MHz</td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 90
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.app_version", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 91
        echo "0.0.0-dev";
        echo "</td>
        </tr>

        <tr>
            <td class=\"title\">";
        // line 95
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.app_url", [], "messages");
        echo "</td>
            <td colspan=\"2\"><a href=\"https://grasehotspot.org\">GRASE Hotspot</a></td>
        </tr>


        <tr>
            <th class=\"header\" colspan=\"3\">";
        // line 101
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.header.lan", [], "messages");
        echo "</th>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 104
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.ipaddress", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 105
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 105, $this->source); })()), "lan", [], "any", false, false, false, 105), "ipaddress", [], "any", false, false, false, 105), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 108
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.netmask", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 109
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 109, $this->source); })()), "lan", [], "any", false, false, false, 109), "netmask", [], "any", false, false, false, 109), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 112
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.mac", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 113
        echo twig_escape_filter($this->env, twig_upper_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 113, $this->source); })()), "lan", [], "any", false, false, false, 113), "mac", [], "any", false, false, false, 113)), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 116
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.net_interface", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 117
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 117, $this->source); })()), "lan", [], "any", false, false, false, 117), "iface", [], "any", false, false, false, 117), "html", null, true);
        echo "</td>
        </tr>

        <tr>
            <th class=\"header\" colspan=\"3\">";
        // line 121
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.header.wan", [], "messages");
        echo "</th>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 124
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.ipaddress", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 125
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 125, $this->source); })()), "wan", [], "any", false, false, false, 125), "ipaddress", [], "any", false, false, false, 125), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 128
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.netmask", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 129
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 129, $this->source); })()), "wan", [], "any", false, false, false, 129), "netmask", [], "any", false, false, false, 129), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 132
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.gateway", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 133
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 133, $this->source); })()), "wan", [], "any", false, false, false, 133), "gateway", [], "any", false, false, false, 133), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 136
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.dns_primary", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 137
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 137, $this->source); })()), "wan", [], "any", false, false, false, 137), "dnsPrimary", [], "any", false, false, false, 137), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 140
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.dns_secondary", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 141
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 141, $this->source); })()), "wan", [], "any", false, false, false, 141), "dnsSecondary", [], "any", false, false, false, 141), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 144
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.mac", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 145
        echo twig_escape_filter($this->env, twig_upper_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 145, $this->source); })()), "wan", [], "any", false, false, false, 145), "mac", [], "any", false, false, false, 145)), "html", null, true);
        echo "</td>
        </tr>
        <tr>
            <td class=\"title\">";
        // line 148
        echo $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("grase.status.card.net_interface", [], "messages");
        echo "</td>
            <td colspan=\"2\">";
        // line 149
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["systemInfo"]) || array_key_exists("systemInfo", $context) ? $context["systemInfo"] : (function () { throw new RuntimeError('Variable "systemInfo" does not exist.', 149, $this->source); })()), "wan", [], "any", false, false, false, 149), "iface", [], "any", false, false, false, 149), "html", null, true);
        echo "</td>
        </tr>
        </tbody>
    </table>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 156
    public function block_netdata($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "netdata"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "netdata"));

        // line 157
        echo "    <div class=\"card-header\">
        <h3 class=\"card-title\">Netdata</h3>
    </div>
    <div class=\"card-body\">
        <div class=\"tab-content\">

        <div data-netdata=\"system.cpu\"
             data-chart-library=\"gauge\"
             data-width=\"25%\"
             data-after=\"-300\"
             data-points=\"150\"
             data-units=\"%\"
        >
        </div>
        <div data-netdata=\"system.ram\"
             data-dimensions=\"used|buffers|active|wired\"
             data-gauge-max-value=\"100\"
             data-append-options=\"percentage\"
             data-chart-library=\"gauge\"
             data-units=\"%\"
             data-width=\"25%\"
             data-after=\"-300\"
             data-points=\"150\"
        >
        </div>
        <div data-netdata=\"system.net\"
             data-after=\"-300\"
             data-before=\"0\"
        ></div>
            <div data-netdata=\"system.ip\"
                 data-after=\"-300\"
                 data-before=\"0\"
            ></div>

        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    public function getTemplateName()
    {
        return "index.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  472 => 157,  462 => 156,  446 => 149,  442 => 148,  436 => 145,  432 => 144,  426 => 141,  422 => 140,  416 => 137,  412 => 136,  406 => 133,  402 => 132,  396 => 129,  392 => 128,  386 => 125,  382 => 124,  376 => 121,  369 => 117,  365 => 116,  359 => 113,  355 => 112,  349 => 109,  345 => 108,  339 => 105,  335 => 104,  329 => 101,  320 => 95,  313 => 91,  309 => 90,  300 => 86,  296 => 85,  288 => 80,  284 => 79,  277 => 75,  273 => 74,  263 => 69,  259 => 68,  252 => 64,  248 => 63,  241 => 59,  237 => 58,  231 => 55,  222 => 49,  219 => 48,  209 => 47,  196 => 42,  189 => 38,  185 => 36,  183 => 35,  177 => 32,  171 => 28,  161 => 27,  148 => 24,  138 => 23,  125 => 19,  122 => 18,  119 => 14,  116 => 12,  113 => 11,  103 => 10,  85 => 7,  74 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"layout.html.twig\" %}

{% block page_title %}
    {% trans %}grase.status.title{% endtrans %}
{% endblock page_title %}

{% block page_subtitle %}
{% endblock page_subtitle %}

{% block stylesheets %}
    {% if netdataEnabled %}
    <script>var netdataNoBootstrap = true;</script>
    {# TODO make this pull from the current Grase server, through an Apache proxy #}
    <script type=\"text/javascript\" src=\"http://localhost:19999/dashboard.js\"></script>
    {# dashboard.js loads CSS that breaks ours, so we need to let CSS do it's thing and load dashboard.css first,
       followed by our styles so our styles win
    #}
    {% endif %}
    {{ parent() }}
{% endblock stylesheets %}


{% block content_header %}
    <h1>{% trans %}grase.status.title{% endtrans %}</h1>
{% endblock %}

{% block content %}
    <div class=\"container-fluid\">
        <div class=\"row\">
            <div class=\"col-lg-6\">
                <div class=\"card\">
                    {{ block('status_table') }}
                </div>
            </div>
            {% if netdataEnabled %}
            <div class=\"col-lg-6\">
                <div class=\"card\">
                    {{ block('netdata') }}
                </div>
            </div>
            {% endif %}
        </div>
    </div>

{% endblock %}

{% block status_table %}
    <div class=\"card-header\">
        <h3 class=\"card-title\">{% trans %}grase.status.card.systeminfo.title{% endtrans %}</h3>
    </div>
    <div class=\"card-body p-0\">
    <table id=\"groupsTable\" class=\"table table-bordered table-hover\">
        <tbody>
        <tr>
            <th class=\"header\" colspan=\"3\">{% trans %}grase.status.card.header.device_information{% endtrans %}</th>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.model_name{% endtrans %}</td>
            <td colspan=\"2\">{{ applicationName }}</td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.hostname{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.hostname }}</td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.httpserver{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.httpd.software }} via {{ systemInfo.httpd.gateway }}</td>
        </tr>


        <tr>
            <td class=\"title\">{% trans %}grase.status.card.uptime{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.uptime }}</td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.current_time{% endtrans %}</td>
            <td>{{ \"now\"|date('r') }}</td>
            <td></td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.hardware_version{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.cpu.model }} @{{ systemInfo.cpu.speed }}MHz</td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.app_version{% endtrans %}</td>
            <td colspan=\"2\">{{ '0.0.0-dev' }}</td>
        </tr>

        <tr>
            <td class=\"title\">{% trans %}grase.status.card.app_url{% endtrans %}</td>
            <td colspan=\"2\"><a href=\"https://grasehotspot.org\">GRASE Hotspot</a></td>
        </tr>


        <tr>
            <th class=\"header\" colspan=\"3\">{% trans %}grase.status.card.header.lan{% endtrans %}</th>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.ipaddress{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.lan.ipaddress }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.netmask{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.lan.netmask }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.mac{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.lan.mac | upper }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.net_interface{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.lan.iface }}</td>
        </tr>

        <tr>
            <th class=\"header\" colspan=\"3\">{% trans %}grase.status.card.header.wan{% endtrans %}</th>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.ipaddress{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.ipaddress }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.netmask{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.netmask }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.gateway{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.gateway }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.dns_primary{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.dnsPrimary }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.dns_secondary{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.dnsSecondary }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.mac{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.mac|upper }}</td>
        </tr>
        <tr>
            <td class=\"title\">{% trans %}grase.status.card.net_interface{% endtrans %}</td>
            <td colspan=\"2\">{{ systemInfo.wan.iface }}</td>
        </tr>
        </tbody>
    </table>
    </div>
{% endblock %}

{% block netdata %}
    <div class=\"card-header\">
        <h3 class=\"card-title\">Netdata</h3>
    </div>
    <div class=\"card-body\">
        <div class=\"tab-content\">

        <div data-netdata=\"system.cpu\"
             data-chart-library=\"gauge\"
             data-width=\"25%\"
             data-after=\"-300\"
             data-points=\"150\"
             data-units=\"%\"
        >
        </div>
        <div data-netdata=\"system.ram\"
             data-dimensions=\"used|buffers|active|wired\"
             data-gauge-max-value=\"100\"
             data-append-options=\"percentage\"
             data-chart-library=\"gauge\"
             data-units=\"%\"
             data-width=\"25%\"
             data-after=\"-300\"
             data-points=\"150\"
        >
        </div>
        <div data-netdata=\"system.net\"
             data-after=\"-300\"
             data-before=\"0\"
        ></div>
            <div data-netdata=\"system.ip\"
                 data-after=\"-300\"
                 data-before=\"0\"
            ></div>

        </div>
    </div>
{% endblock netdata %}
", "index.html.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/index.html.twig");
    }
}
