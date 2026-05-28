using back.Data;
using back.Helpers;

public class TokenValidationMiddleware
{
    private readonly RequestDelegate _next;

    public TokenValidationMiddleware(RequestDelegate next)
    {
        _next = next;
    }

    public async Task InvokeAsync(HttpContext context)
    {
        // Verifica se a rota é privada
        if (context.Request.Path.StartsWithSegments("/api/private"))
        {
            var user_token = context.Request.Headers["User-Token"].ToString();
            var user_id = context.Request.Headers["User-Id"].ToString();
            
            if (string.IsNullOrEmpty(user_token))
            {
                context.Response.StatusCode = StatusCodes.Status401Unauthorized;
                await context.Response.WriteAsync("Unauthorized");
                return;
            }

            var dbContext = context.RequestServices.GetService<AppDbContext>();

            if(dbContext == null)
            {
                context.Response.StatusCode = StatusCodes.Status500InternalServerError;
                await context.Response.WriteAsync("Internal Server Error");
                return;
            }

            var account = dbContext.Accounts
                .AsEnumerable()
                .FirstOrDefault(a => a.id == int.Parse(user_id));

            if(account == null || !Crypto.ValidateToken(user_token, account.token!))
            {
                context.Response.StatusCode = StatusCodes.Status401Unauthorized;
                await context.Response.WriteAsync("Unauthorized");
                return;
            }
        }

        await _next(context);
    }
}