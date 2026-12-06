<h1>Custom Error Handler</h1>

<p>
NanoMVC allows you to define your own custom error handler class to handle system-level errors such as exceptions and warnings.
This gives you the flexibility to log, display, or process errors in a way that fits your application.
</p>

<h2>Learning by Example</h2>

<ol>
  <li>
    <strong>Create a new plugin file</strong><br>
    Add a new file to:<br>
    <code>/myapp/plugins/&#8203;my_errorhandler.php</code>
  </li>

  <li>
    <strong>Extend the built-in error handler</strong><br>
    In your new file, define your class by extending <code>NanoMVC_ErrorHandler</code>:<br>

<pre><code>class My_ErrorHandler extends NanoMVC_ErrorHandler {

  // Put your logic here

}</code></pre>
  </li>

  <li>
    <strong>Update application config</strong><br>
    Open:<br>
    <code>/myapp/configs/&#8203;config_application.php</code><br>
    and specify your custom handler:

<pre><code>return [

  // PHP class that handles system errors
 ,'error_handler_class' => 'My_ErrorHandler'

];</code></pre>
  </li>
</ol>

<p>
<strong>Result:</strong> NanoMVC will automatically locate and instantiate
<code>My_ErrorHandler</code> when configuring error handling for the application.
All error and exception handling will pass through your overridden methods.
</p>

<p>
You can override only what you need — such as logging logic — and leave the rest to the base class.
This allows you to extend behavior without rewriting it from scratch.
</p>

<h2>HTTP Error Codes and Views</h2>

<p>
NanoMVC automatically sends an appropriate HTTP status header when an error occurs.
If no specific code is provided, the framework defaults to sending a
<strong>500 Internal Server Error</strong> header.
</p>

<p>
To trigger specific error views and headers (such as a 404 page), you can throw an exception with the desired code:
</p>

<pre><code>throw new Exception('Page not found', 404);</code></pre>

<p>
NanoMVC uses different views depending on the error type.
By default, standard errors use <code>error_view.php</code>,
while 404 and 410 errors use <code>notfound_view.php</code>.
</p>

<p>
You can customize these views by placing your own versions in
<code>/myapp/views/</code> or <code>/myfiles/views/</code>.
Your customized version will automatically take precedence over the system version.
</p>

<p>
Use <code>error_views</code> in <code>config_&#8203;application.php</code> to select HTML error views by name.
</p>

<pre><code>return [
  'error_views' => [ 'error'    => 'errors/general'
                    ,'notfound' => 'errors/missing'
                   ]
];</code></pre>

<p>
These names resolve to <code>errors/general_&#8203;view.php</code> and <code>errors/missing_&#8203;view.php</code>
in the usual view directories. Each entry is optional and falls back to its default when omitted.
The <code>notfound</code> entry applies to both HTTP 404 and HTTP 410.
</p>

<p>
If the selected view fails, the handler discards its partial output and prints a minimal error response directly.
When error details are enabled, the HTML response includes the original message, file and line, the previous-exception chain and stack trace, and the reason the view failed.
</p>

<h2>Error Diagnostics</h2>

<p>
The label above the error shows its kind: <code>HTTP error:</code> for known HTTP status codes and <code>PHP error:</code> for PHP errors.
</p>

<p>
When <code>display_errors=1</code> and the error matches the current <code>error_reporting</code> level (a known HTTP status code, code <code>0</code>, or a PHP error level), the HTML error views additionally show diagnostics: the exception class and code, message, file and line.
</p>

<p>
If the exception was wrapped (for example by the view renderer or a plugin), the full chain of previous exceptions is collected via <code>getPrevious()</code> and shown as an <strong>Exception chain</strong> list, together with the stack <strong>Trace</strong>.
Both are rendered as collapsible <code>&lt;details&gt;</code> blocks, and long strings (over 200 characters) are truncated with an expand-on-click control.
The same shared partial <code>error_diag&#8203;_view.php</code> renders the diagnostics, so custom error views can include it as well.
</p>

<h2>JSON Error Responses</h2>

<p>
If the GET parameter <code>is_ajax_json</code> is present in the request,
NanoMVC automatically returns errors using <code>json_view.php</code>
and sends the appropriate JSON content type header.
If the JSON view fails, the handler returns the same error fields directly.
</p>

<p>
The response always contains <code>err_type</code> (<code>HTTP</code> or <code>PHP</code>), <code>err_code</code> and <code>err_name</code>.
When diagnostics are enabled (see above), it also includes <code>err_class</code>, <code>err_msg</code>, <code>err_file</code>, <code>err_line</code>, plus <code>err_prev</code> (the chain of previous exceptions) and <code>err_trace</code> (the stack trace).
</p>

<p>
This is useful for AJAX requests and API endpoints.
</p>

<h2>Supported HTTP Status Codes</h2>

<pre><code>400 => Bad Request
401 => Unauthorized
403 => Forbidden
404 => Not Found
405 => Method Not Allowed
408 => Request Timeout
410 => Gone
429 => Too Many Requests
500 => Internal Server Error
501 => Not Implemented
502 => Bad Gateway
503 => Service Unavailable
504 => Gateway Timeout</code></pre>
