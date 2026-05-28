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

/* dnsmasqNetworkSettings.txt.twig */
class __TwigTemplate_2aa2827bdd911d62fff46344d64ec7a6 extends \Twig\Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dnsmasqNetworkSettings.txt.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dnsmasqNetworkSettings.txt.twig"));

        // line 1
        echo "#### This file is auto generated                              ####
#### Please do not edit it.                                   ####
#### Changes can be made in the Grase Hotspot Admin interface ####

#chilli_lanip ";
        // line 5
        echo (isset($context["lanIP"]) || array_key_exists("lanIP", $context) ? $context["lanIP"] : (function () { throw new RuntimeError('Variable "lanIP" does not exist.', 5, $this->source); })());
        echo "
#chilli_wanif ";
        // line 6
        echo (isset($context["wanInterface"]) || array_key_exists("wanInterface", $context) ? $context["wanInterface"] : (function () { throw new RuntimeError('Variable "wanInterface" does not exist.', 6, $this->source); })());
        echo "
#chilli_lanif ";
        // line 7
        echo (isset($context["lanInterface"]) || array_key_exists("lanInterface", $context) ? $context["lanInterface"] : (function () { throw new RuntimeError('Variable "lanInterface" does not exist.', 7, $this->source); })());
        echo "
#chilli_network ";
        // line 8
        echo (isset($context["lanNetwork"]) || array_key_exists("lanNetwork", $context) ? $context["lanNetwork"] : (function () { throw new RuntimeError('Variable "lanNetwork" does not exist.', 8, $this->source); })());
        echo "
#chilli_netmask ";
        // line 9
        echo (isset($context["lanNetmask"]) || array_key_exists("lanNetmask", $context) ? $context["lanNetmask"] : (function () { throw new RuntimeError('Variable "lanNetmask" does not exist.', 9, $this->source); })());
        echo "

address=/grasehotspot.lan/";
        // line 11
        echo (isset($context["lanIP"]) || array_key_exists("lanIP", $context) ? $context["lanIP"] : (function () { throw new RuntimeError('Variable "lanIP" does not exist.', 11, $this->source); })());
        echo "
address=/logout/1.0.0.0
address=/logoff/1.0.0.0

no-resolv
strict-order

expand-hosts
domain=hotspot.lan

";
        // line 21
        if ((twig_length_filter($this->env, (isset($context["dnsServers"]) || array_key_exists("dnsServers", $context) ? $context["dnsServers"] : (function () { throw new RuntimeError('Variable "dnsServers" does not exist.', 21, $this->source); })())) == 0)) {
            // line 23
            echo "#default dns servers and Cloudflare Family filter
server=1.1.1.3
server=1.0.0.3
";
        }
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["dnsServers"]) || array_key_exists("dnsServers", $context) ? $context["dnsServers"] : (function () { throw new RuntimeError('Variable "dnsServers" does not exist.', 27, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["dnsServer"]) {
            // line 28
            echo "server=";
            echo $context["dnsServer"];
            echo "
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['dnsServer'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        echo "
";
        // line 31
        if ((twig_length_filter($this->env, (isset($context["bogusNX"]) || array_key_exists("bogusNX", $context) ? $context["bogusNX"] : (function () { throw new RuntimeError('Variable "bogusNX" does not exist.', 31, $this->source); })())) > 0)) {
            // line 32
            echo "# Sometimes we get a DNS server that gives us bogus NX records, we can block them here
";
            // line 33
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable((isset($context["bogusNX"]) || array_key_exists("bogusNX", $context) ? $context["bogusNX"] : (function () { throw new RuntimeError('Variable "bogusNX" does not exist.', 33, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["bogusNXIP"]) {
                // line 34
                echo "bogus-nxdomain=";
                echo $context["bogusNXIP"];
                echo "
";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['bogusNXIP'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        // line 37
        echo "
# last updated ";
        // line 38
        echo (isset($context["lastChangedTimestamp"]) || array_key_exists("lastChangedTimestamp", $context) ? $context["lastChangedTimestamp"] : (function () { throw new RuntimeError('Variable "lastChangedTimestamp" does not exist.', 38, $this->source); })());
        echo "
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    public function getTemplateName()
    {
        return "dnsmasqNetworkSettings.txt.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  129 => 38,  126 => 37,  116 => 34,  112 => 33,  109 => 32,  107 => 31,  104 => 30,  95 => 28,  91 => 27,  85 => 23,  83 => 21,  70 => 11,  65 => 9,  61 => 8,  57 => 7,  53 => 6,  49 => 5,  43 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("#### This file is auto generated                              ####
#### Please do not edit it.                                   ####
#### Changes can be made in the Grase Hotspot Admin interface ####

#chilli_lanip {{ lanIP }}
#chilli_wanif {{ wanInterface }}
#chilli_lanif {{ lanInterface }}
#chilli_network {{ lanNetwork }}
#chilli_netmask {{ lanNetmask }}

address=/grasehotspot.lan/{{ lanIP }}
address=/logout/1.0.0.0
address=/logoff/1.0.0.0

no-resolv
strict-order

expand-hosts
domain=hotspot.lan

{% if dnsServers|length == 0 %}
{# No dns servers set so default to Cloudflare Family https://blog.cloudflare.com/introducing-1-1-1-1-for-families/ #}
#default dns servers and Cloudflare Family filter
server=1.1.1.3
server=1.0.0.3
{% endif %}
{% for dnsServer in dnsServers  %}
server={{ dnsServer }}
{% endfor %}

{%  if bogusNX|length > 0 %}
# Sometimes we get a DNS server that gives us bogus NX records, we can block them here
{% for bogusNXIP in bogusNX %}
bogus-nxdomain={{ bogusNXIP }}
{% endfor %}
{% endif %}

# last updated {{ lastChangedTimestamp }}
", "dnsmasqNetworkSettings.txt.twig", "/home/charles/src/grase-www-portal/files/usr/share/grase/symfony4/templates/dnsmasqNetworkSettings.txt.twig");
    }
}
