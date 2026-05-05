<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* themes/contrib/socialblue/templates/group/group--hero--sky.html.twig */
class __TwigTemplate_ee4c738037e42c560689088fd856158f extends Template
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
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/hero"), "html", null, true);
        yield "

";
        // line 3
        $context["cover_classes"] = ["cover hero__group", ((        // line 5
($context["group_hero_styled_image_url"] ?? null)) ? ("cover-img cover-img-gradient") : (""))];
        // line 7
        yield "
<div";
        // line 8
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["cover_classes"] ?? null)], "method", false, false, true, 8), 8, $this->source), "html", null, true);
        yield " ";
        if (($context["group_hero_styled_image_url"] ?? null)) {
            yield " style=\"background-image: url('";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_hero_styled_image_url"] ?? null), 8, $this->source), "html", null, true);
            yield "');\" ";
        }
        yield ">
  <div class=\"hero__bgimage-overlay\"></div>
  ";
        // line 10
        if (($context["group_edit_url"] ?? null)) {
            // line 11
            yield "    <div class=\"hero-action-button\">
      <a href=\"";
            // line 12
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_edit_url"] ?? null), 12, $this->source), "html", null, true);
            yield "\" title=\"";
            echo t("Edit group", array());
            yield "\" class=\"btn btn-default btn-floating\">
        <svg class=\"icon-gray icon-medium\">
          <title>";
            // line 14
            echo t("Edit group", array());
            yield "</title>
          <use xlink:href=\"#icon-edit\"></use>
        </svg>
      </a>
    </div>
  ";
        }
        // line 20
        yield "  <div class=\"cover-wrap\">
    <header class=\"page-title\">
      ";
        // line 22
        if (($context["group_type"] ?? null)) {
            // line 23
            yield "        <div class=\"teaser__tag\">
          ";
            // line 24
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_type"] ?? null), 24, $this->source), "html", null, true);
            yield "
        </div>
      ";
        }
        // line 27
        yield "      <h1>";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "label", [], "any", false, false, true, 27), 27, $this->source), "html", null, true);
        yield "</h1>
      ";
        // line 28
        if (($context["group_settings_help"] ?? null)) {
            // line 29
            yield "        <span>
          ";
            // line 30
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_settings_help"] ?? null), 30, $this->source), "html", null, true);
            yield "
        </span>
      ";
        }
        // line 33
        yield "    </header>
    <footer class=\"hero-footer\">
      <div class=\"hero-footer__text\">
        ";
        // line 36
        if (( !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 36))) &&  !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 36))))) {
            // line 37
            yield "          <svg class=\"hero-footer-icon\">
            <title>";
            // line 38
            echo t("Located at:", array());
            yield "</title>
            <use xlink:href=\"#icon-location\"></use>
          </svg>
        ";
        }
        // line 42
        yield "        <span class=\"inline-center\">
          ";
        // line 43
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 43), 43, $this->source), "html", null, true);
        yield "
          ";
        // line 44
        if (( !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 44))) &&  !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 44))))) {
            yield " &bullet;";
        }
        // line 45
        yield "          ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 45), 45, $this->source), "html", null, true);
        yield " </span>
      </div>
    </footer>
  </div> ";
        // line 49
        yield "</div> ";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["group_hero_styled_image_url", "attributes", "group_edit_url", "group_type", "content", "group_settings_help"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/group/group--hero--sky.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  149 => 49,  142 => 45,  138 => 44,  134 => 43,  131 => 42,  124 => 38,  121 => 37,  119 => 36,  114 => 33,  108 => 30,  105 => 29,  103 => 28,  98 => 27,  92 => 24,  89 => 23,  87 => 22,  83 => 20,  74 => 14,  67 => 12,  64 => 11,  62 => 10,  51 => 8,  48 => 7,  46 => 5,  45 => 3,  40 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{{ attach_library('socialbase/hero') }}

{% set cover_classes = [
  'cover hero__group',
  group_hero_styled_image_url ? 'cover-img cover-img-gradient',
] %}

<div{{ attributes.addClass(cover_classes) }} {% if group_hero_styled_image_url %} style=\"background-image: url('{{ group_hero_styled_image_url }}');\" {% endif %}>
  <div class=\"hero__bgimage-overlay\"></div>
  {% if group_edit_url %}
    <div class=\"hero-action-button\">
      <a href=\"{{ group_edit_url }}\" title=\"{% trans %}Edit group{% endtrans %}\" class=\"btn btn-default btn-floating\">
        <svg class=\"icon-gray icon-medium\">
          <title>{% trans %}Edit group{% endtrans %}</title>
          <use xlink:href=\"#icon-edit\"></use>
        </svg>
      </a>
    </div>
  {% endif %}
  <div class=\"cover-wrap\">
    <header class=\"page-title\">
      {% if group_type %}
        <div class=\"teaser__tag\">
          {{ group_type }}
        </div>
      {% endif %}
      <h1>{{ content.label }}</h1>
      {% if group_settings_help %}
        <span>
          {{ group_settings_help }}
        </span>
      {% endif %}
    </header>
    <footer class=\"hero-footer\">
      <div class=\"hero-footer__text\">
        {% if content.field_group_location|render is not empty and content.field_group_address|render is not empty %}
          <svg class=\"hero-footer-icon\">
            <title>{% trans %}Located at: {% endtrans %}</title>
            <use xlink:href=\"#icon-location\"></use>
          </svg>
        {% endif %}
        <span class=\"inline-center\">
          {{ content.field_group_location }}
          {% if content.field_group_location|render is not empty and content.field_group_address|render is not empty %} &bullet;{% endif %}
          {{ content.field_group_address }} </span>
      </div>
    </footer>
  </div> {# cover-wrap #}
</div> {# cover #}
", "themes/contrib/socialblue/templates/group/group--hero--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/group/group--hero--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 3, "if" => 8, "trans" => 12);
        static $filters = array("escape" => 1, "render" => 36);
        static $functions = array("attach_library" => 1);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'trans'],
                ['escape', 'render'],
                ['attach_library'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
