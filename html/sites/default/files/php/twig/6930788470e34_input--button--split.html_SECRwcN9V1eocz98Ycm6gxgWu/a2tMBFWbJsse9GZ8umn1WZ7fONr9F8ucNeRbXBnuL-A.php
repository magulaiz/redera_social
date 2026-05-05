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

/* themes/contrib/socialbase/templates/form/input--button--split.html.twig */
class __TwigTemplate_cb0bbd05e482a8ff080c621d3c083d59 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'input' => [$this, 'block_input'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "input--button.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("input--button.html.twig", "themes/contrib/socialbase/templates/form/input--button--split.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["default_button", "icon_only", "attributes", "classes", "label", "icon", "icon_position", "children", "theme", "button_type", "button_level", "split_button_attributes"]);    }

    // line 25
    public function block_input($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 26
        yield "  ";
        $___internal_parse_0_ = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 27
            yield "    ";
            if (($context["default_button"] ?? null)) {
                // line 28
                yield "      ";
                if (($context["icon_only"] ?? null)) {
                    // line 29
                    yield "        <button";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null), "icon-only"], "method", false, false, true, 29), 29, $this->source), "html", null, true);
                    yield ">
          <span class=\"sr-only\">";
                    // line 30
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 30, $this->source), "html", null, true);
                    yield "</span>
          ";
                    // line 31
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["icon"] ?? null), 31, $this->source), "html", null, true);
                    yield "
        </button>
      ";
                } else {
                    // line 34
                    yield "        ";
                    if ((($context["icon_position"] ?? null) == "after")) {
                        // line 35
                        yield "          <button";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 35), 35, $this->source), "html", null, true);
                        yield ">";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 35, $this->source), "html", null, true);
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["icon"] ?? null), 35, $this->source), "html", null, true);
                        yield "</button>";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["children"] ?? null), 35, $this->source), "html", null, true);
                        yield "
        ";
                    } else {
                        // line 37
                        yield "          <button";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 37), 37, $this->source), "html", null, true);
                        yield ">";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["icon"] ?? null), 37, $this->source), "html", null, true);
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 37, $this->source), "html", null, true);
                        yield "</button>";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["children"] ?? null), 37, $this->source), "html", null, true);
                        yield "
        ";
                    }
                    // line 39
                    yield "      ";
                }
                // line 40
                yield "    ";
            }
            // line 41
            yield "    ";
            // line 42
            $context["classes"] = ["btn", ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 44
($context["theme"] ?? null), "settings", [], "any", false, false, true, 44), "button_size", [], "any", false, false, true, 44)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["theme"] ?? null), "settings", [], "any", false, false, true, 44), "button_size", [], "any", false, false, true, 44)) : ("")), "dropdown-toggle", (((            // line 46
($context["button_type"] ?? null) == "default")) ? ("btn-default") : ("")), (((            // line 47
($context["button_type"] ?? null) == "flat")) ? ("btn-flat") : ("")), (((            // line 48
($context["button_type"] ?? null) == "primary")) ? ("btn-primary") : ("")), (((            // line 49
($context["button_level"] ?? null) == "raised")) ? ("btn-raised") : (""))];
            // line 52
            yield "
    <button";
            // line 53
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["split_button_attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 53), 53, $this->source), "html", null, true);
            yield " type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
      ";
            // line 54
            if ( !($context["default_button"] ?? null)) {
                // line 55
                yield "        ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 55, $this->source), "html", null, true);
                yield "
      ";
            }
            // line 57
            yield "      <span class=\"caret\"></span>
      <span class=\"sr-only\">";
            // line 58
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Toggle Dropdown"));
            yield "</span>
    </button>
    ";
            // line 60
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["children"] ?? null), 60, $this->source), "html", null, true);
            yield "
  ";
            return; yield '';
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 26
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(Twig\Extension\CoreExtension::spaceless($___internal_parse_0_));
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/form/input--button--split.html.twig";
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
        return array (  147 => 26,  141 => 60,  136 => 58,  133 => 57,  127 => 55,  125 => 54,  121 => 53,  118 => 52,  116 => 49,  115 => 48,  114 => 47,  113 => 46,  112 => 44,  111 => 42,  109 => 41,  106 => 40,  103 => 39,  92 => 37,  81 => 35,  78 => 34,  72 => 31,  68 => 30,  63 => 29,  60 => 28,  57 => 27,  54 => 26,  50 => 25,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"input--button.html.twig\" %}
{#
/**
 * @file
 * Theme suggestion for \"button__split\" input form element.
 *
 * Available variables:
 * - attributes: A list of HTML attributes for the input element.
 * - children: Optional additional rendered elements.
 * - icon: An icon.
 * - icon_only: Flag to display only the icon and not the label.
 * - icon_position: Where an icon should be displayed.
 * - label: button label.
 * - prefix: Markup to display before the input element.
 * - suffix: Markup to display after the input element.
 * - type: The type of input.
 *
 * @see \\Drupal\\bootstrap\\Plugin\\Preprocess\\InputButton
 * @see \\Drupal\\bootstrap\\Plugin\\Preprocess\\Input
 * @see template_preprocess_input()
 *
 * @ingroup templates
 */
#}
{% block input %}
  {% apply spaceless %}
    {% if default_button %}
      {% if icon_only %}
        <button{{ attributes.addClass(classes, 'icon-only') }}>
          <span class=\"sr-only\">{{ label }}</span>
          {{ icon }}
        </button>
      {% else %}
        {% if icon_position == 'after' %}
          <button{{ attributes.addClass(classes) }}>{{ label }}{{ icon }}</button>{{ children }}
        {% else %}
          <button{{ attributes.addClass(classes) }}>{{ icon }}{{ label }}</button>{{ children }}
        {% endif %}
      {% endif %}
    {% endif %}
    {%
      set classes = [
        'btn',
        theme.settings.button_size ? theme.settings.button_size,
        'dropdown-toggle',
        button_type == 'default' ? 'btn-default',
        button_type == 'flat' ? 'btn-flat',
        button_type == 'primary' ? 'btn-primary',
        button_level == 'raised' ? 'btn-raised',
      ]
    %}

    <button{{ split_button_attributes.addClass(classes) }} type=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
      {% if not default_button %}
        {{ label }}
      {% endif %}
      <span class=\"caret\"></span>
      <span class=\"sr-only\">{{ 'Toggle Dropdown'|t }}</span>
    </button>
    {{ children }}
  {% endapply %}
{% endblock %}
", "themes/contrib/socialbase/templates/form/input--button--split.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/form/input--button--split.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("apply" => 26, "if" => 27, "set" => 42);
        static $filters = array("escape" => 29, "t" => 58, "spaceless" => 26);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['apply', 'if', 'set'],
                ['escape', 't', 'spaceless'],
                [],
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
