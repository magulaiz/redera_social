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

/* themes/contrib/socialbase/templates/form/datetime-wrapper.html.twig */
class __TwigTemplate_df2a96af64fe3adf884ced9e73940695 extends Template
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
        // line 19
        $context["title_classes"] = ["control-label", ((        // line 21
($context["required"] ?? null)) ? ("form-required") : (""))];
        // line 24
        yield "
";
        // line 26
        $context["classes"] = [((        // line 27
($context["errors"] ?? null)) ? ("error has-error") : (""))];
        // line 30
        yield "
<div";
        // line 31
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 31), 31, $this->source), "html", null, true);
        yield ">
";
        // line 32
        if (($context["title"] ?? null)) {
            // line 33
            yield "  <label";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["title_attributes"] ?? null), "addClass", [($context["title_classes"] ?? null)], "method", false, false, true, 33), 33, $this->source), "html", null, true);
            yield ">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title"] ?? null), 33, $this->source), "html", null, true);
            yield "</label>
  ";
            // line 34
            if (($context["required"] ?? null)) {
                // line 35
                yield "    <span class=\"form-required\">*</span>
  ";
            }
        }
        // line 38
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["content"] ?? null), 38, $this->source), "html", null, true);
        yield "
";
        // line 39
        if (($context["errors"] ?? null)) {
            // line 40
            yield "  <div class=\"form-item--error-message alert alert-danger alert-sm alert-dismissible form-control-radius\">
    ";
            // line 41
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["errors"] ?? null), 41, $this->source), "html", null, true);
            yield "
    <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"";
            // line 42
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Close"));
            yield "\">
      <span aria-hidden=\"true\">&times;</span>
    </button>
  </div>
  <br />
";
        }
        // line 48
        if (($context["description"] ?? null)) {
            // line 49
            yield "  <div class=\"help-block\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["description"] ?? null), 49, $this->source), "html", null, true);
            yield "</div>
";
        }
        // line 51
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["required", "errors", "attributes", "title", "title_attributes", "content", "description"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/form/datetime-wrapper.html.twig";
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
        return array (  102 => 51,  96 => 49,  94 => 48,  85 => 42,  81 => 41,  78 => 40,  76 => 39,  72 => 38,  67 => 35,  65 => 34,  58 => 33,  56 => 32,  52 => 31,  49 => 30,  47 => 27,  46 => 26,  43 => 24,  41 => 21,  40 => 19,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation of a datetime form wrapper.
 *
 * Available variables:
 * - content: The form element to be output, usually a datelist, or datetime.
 * - title: The title of the form element.
 * - title_attributes: HTML attributes for the title wrapper.
 * - description: Description text for the form element.
 * - required: An indicator for whether the associated form element is required.
 *
 * @ingroup templates
 *
 * @see template_preprocess_datetime_wrapper()
 */
#}
{%
  set title_classes = [
    'control-label',
    required ? 'form-required',
  ]
%}

{%
  set classes = [
    errors ? 'error has-error',
  ]
%}

<div{{ attributes.addClass(classes) }}>
{% if title %}
  <label{{ title_attributes.addClass(title_classes) }}>{{ title }}</label>
  {% if required %}
    <span class=\"form-required\">*</span>
  {% endif %}
{% endif %}
{{ content }}
{% if errors %}
  <div class=\"form-item--error-message alert alert-danger alert-sm alert-dismissible form-control-radius\">
    {{ errors }}
    <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"{{ \"Close\"|t }}\">
      <span aria-hidden=\"true\">&times;</span>
    </button>
  </div>
  <br />
{% endif %}
{% if description %}
  <div class=\"help-block\">{{ description }}</div>
{% endif %}
</div>
", "themes/contrib/socialbase/templates/form/datetime-wrapper.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/form/datetime-wrapper.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 19, "if" => 32);
        static $filters = array("escape" => 31, "t" => 42);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if'],
                ['escape', 't'],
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
