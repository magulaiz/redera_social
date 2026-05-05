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

/* profiles/contrib/social/modules/social_features/social_group/templates/join.html.twig */
class __TwigTemplate_b8fcf4f006857115a9903771428c2b26 extends Template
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
        // line 16
        if (($context["primary"] ?? null)) {
            // line 17
            yield "  <div class=\"hero-footer__cta\">
    <div";
            // line 18
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["attributes"] ?? null), 18, $this->source), "html", null, true);
            yield ">
      ";
            // line 19
            if (($context["secondaries"] ?? null)) {
                // line 20
                yield "        ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["primary"] ?? null), "label", [], "any", false, false, true, 20)) {
                    // line 21
                    yield "          <a";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["primary"] ?? null), "attributes", [], "any", false, false, true, 21), "addClass", ["form-item", "btn", "btn-accent", "btn-lg", "btn-raised"], "method", false, false, true, 21), 21, $this->source), "html", null, true);
                    yield ">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["primary"] ?? null), "label", [], "any", false, false, true, 21), 21, $this->source), "html", null, true);
                    yield "</a>
          <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-accent btn-lg btn-raised dropdown-toggle waves-effect waves-btn waves-light margin-left-m\"><span class=\"caret\"></span></button>
        ";
                } else {
                    // line 24
                    yield "          <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-accent btn-lg btn-raised dropdown-toggle btn-block\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["primary"] ?? null), 24, $this->source), "html", null, true);
                    yield "<span class=\"caret\"></span></button>
        ";
                }
                // line 26
                yield "        <ul class=\"dropdown-menu dropdown-menu-right\">
          ";
                // line 27
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["secondaries"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["secondary"]) {
                    // line 28
                    yield "            <li>";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed($context["secondary"], 28, $this->source), "html", null, true);
                    yield "</li>
          ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['secondary'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 30
                yield "        </ul>
      ";
            } else {
                // line 32
                yield "        <a";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["primary"] ?? null), "attributes", [], "any", false, false, true, 32), "addClass", ["btn", "btn-block"], "method", false, false, true, 32), 32, $this->source), "html", null, true);
                yield ">";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["primary"] ?? null), "label", [], "any", false, false, true, 32), 32, $this->source), "html", null, true);
                yield "</a>
      ";
            }
            // line 34
            yield "    </div>

    ";
            // line 36
            if (($context["invite_widget"] ?? null)) {
                // line 37
                yield "      <div class=\"btn-group\">
        <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-default btn-block dropdown-toggle\">
          ";
                // line 39
                echo t("Invite", array());
                yield "<span class=\"caret\"></span>
        </button>
        <div class=\"dropdown-menu dropdown-menu--invite\">
          ";
                // line 42
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["invite_widget"] ?? null), 42, $this->source), "html", null, true);
                yield "
        </div>
      </div>
    ";
            }
            // line 46
            yield "  </div>
";
        }
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["primary", "attributes", "secondaries", "invite_widget"]);        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "profiles/contrib/social/modules/social_features/social_group/templates/join.html.twig";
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
        return array (  120 => 46,  113 => 42,  107 => 39,  103 => 37,  101 => 36,  97 => 34,  89 => 32,  85 => 30,  76 => 28,  72 => 27,  69 => 26,  63 => 24,  54 => 21,  51 => 20,  49 => 19,  45 => 18,  42 => 17,  40 => 16,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation for join actions.
 *
 * Available variables:
 * - attributes: HTML attributes to apply to the wrapper.
 * - primary: The primary element.
 * - secondaries: The secondary elements.
 *
 * @see template_preprocess_join()
 *
 * @ingroup themeable
 */
#}
{% if primary %}
  <div class=\"hero-footer__cta\">
    <div{{ attributes }}>
      {% if secondaries %}
        {% if primary.label %}
          <a{{ primary.attributes.addClass('form-item', 'btn', 'btn-accent', 'btn-lg', 'btn-raised') }}>{{ primary.label }}</a>
          <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-accent btn-lg btn-raised dropdown-toggle waves-effect waves-btn waves-light margin-left-m\"><span class=\"caret\"></span></button>
        {% else %}
          <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-accent btn-lg btn-raised dropdown-toggle btn-block\">{{ primary }}<span class=\"caret\"></span></button>
        {% endif %}
        <ul class=\"dropdown-menu dropdown-menu-right\">
          {% for secondary in secondaries %}
            <li>{{ secondary }}</li>
          {% endfor %}
        </ul>
      {% else %}
        <a{{ primary.attributes.addClass('btn', 'btn-block') }}>{{ primary.label }}</a>
      {% endif %}
    </div>

    {% if invite_widget %}
      <div class=\"btn-group\">
        <button type=\"button\" autocomplete=\"off\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" class=\"btn btn-default btn-block dropdown-toggle\">
          {% trans %}Invite{% endtrans %}<span class=\"caret\"></span>
        </button>
        <div class=\"dropdown-menu dropdown-menu--invite\">
          {{ invite_widget }}
        </div>
      </div>
    {% endif %}
  </div>
{% endif %}
", "profiles/contrib/social/modules/social_features/social_group/templates/join.html.twig", "/var/www/html/html/profiles/contrib/social/modules/social_features/social_group/templates/join.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("if" => 16, "for" => 27, "trans" => 39);
        static $filters = array("escape" => 18);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['if', 'for', 'trans'],
                ['escape'],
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
