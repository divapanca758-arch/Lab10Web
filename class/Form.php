<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: ["required" => true, "value" => "default"]
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attr" => $attr
        ];
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function valueOf($field)
    {
        if (array_key_exists($field["name"], $this->values)) return $this->values[$field["name"]];
        return $field["attr"]["value"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $this->valueOf($field);
            $req   = !empty($field["attr"]["required"]) ? ' required' : '';

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $req . '>' . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $value = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $value), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                default: // text, date, email
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name . '" value="'
                        . $this->e(is_array($value) ? '' : $value) . '"' . $req . '>';
            }
            if (!empty($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
