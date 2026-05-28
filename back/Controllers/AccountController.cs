using Microsoft.AspNetCore.Mvc;
using back.Data;
using back.Models;
using back.Helpers;

namespace back.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class AccountController : ControllerBase
    {
        private readonly AppDbContext _context;
        private readonly ILogger<AccountController> _logger;

        public AccountController(AppDbContext context, ILogger<AccountController> logger)
        {
            _context = context;
            _logger = logger;
        }

        [HttpPost("create")]
        public IActionResult Create([FromBody] CreateAccount account)
        {
            if (ModelState.IsValid)
            {
                _context.Accounts.Add(new Account
                {
                    email = account.email,
                    password = Crypto.Encrypt(account.password),
                    name = account.name
                });
                _context.SaveChanges();
                return Ok();
            }
            return BadRequest();
        }

        [HttpGet]
        public IActionResult GetAll()
        {
            try
            {
                var accounts = _context.Accounts.ToList();
                return Ok(accounts);
            } 
            catch (Exception e)
            {
                return BadRequest(e.Message);
            }
        }

        [HttpGet("{email}")]
        public IActionResult GetByEmail(string email)
        {
            try
            {
                var account = _context.Accounts.FirstOrDefault(a => a.email == email);
                return Ok(account);
            }
            catch (Exception e)
            {
                return BadRequest(e.Message);
            }
        }

        [HttpPut("{id}")]
        public IActionResult Update(int id, [FromBody] Account account)
        {
            try
            {
                var accountToUpdate = _context.Accounts.FirstOrDefault(a => a.id == id);
                if (accountToUpdate != null)
                {
                    accountToUpdate.email = account.email;
                    accountToUpdate.password = account.password;
                    accountToUpdate.name = account.name;
                    _context.SaveChanges();
                    return Ok();
                }
                return NotFound();
            }
            catch (Exception e)
            {
                return BadRequest(e.Message);
            }
        }

        [HttpDelete("{id}")]
        public IActionResult Delete(int id)
        {
            try
            {
                var accountToDelete = _context.Accounts.Find(id);
                if (accountToDelete != null)
                {
                    _context.Accounts.Remove(accountToDelete);
                    _context.SaveChanges();
                    return Ok();
                }
                return NotFound();
            }
            catch (Exception e)
            {
                return BadRequest(e.Message);
            }
        }

        [HttpPost("login")]
        public IActionResult Login([FromBody] Login login)
        {
            _logger.LogInformation("Login attempt");
            try
            {
                var account = _context.Accounts.FirstOrDefault(a => a.email == login.email);
                if (account == null)
                {
                    return StatusCode(StatusCodes.Status401Unauthorized, new ApiResponse<object>
                    {
                        Success = true,
                        Message = "Email inválido"
                    });
                }
                else if (!Crypto.ValidatePassword(login.password, account.password))
                {
                    return StatusCode(StatusCodes.Status401Unauthorized, new ApiResponse<object>
                    {
                        Success = true,
                        Message = "Senha inválida"
                    });
                }

                var (token, hash) = Crypto.GenerateToken();
                account.token = hash;
                _context.SaveChanges();

                return Ok(new ApiResponse<object>
                {
                    Success = true,
                    Message = "Login bem sucedido",
                    Data = new
                    {
                        token = token,
                        account_id = account.id
                    }
                });
            }
            catch (Exception e)
            {
                return BadRequest(new ApiResponse<object>
                {
                    Success = false,
                    Message = e.Message
                });
            }
        }
    }
}