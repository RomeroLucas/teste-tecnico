using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using back.Data;
using back.Models;
using back.Helpers;

namespace MinhaPrimeiraApi.Controllers
{
    [ApiController]
    [Route("api/private/[controller]")]
    public class PublicationsController : ControllerBase
    {
        private readonly AppDbContext _context;

        public PublicationsController(AppDbContext context)
        {
            _context = context;
        }

        [HttpGet()]
        [Route("/api/public/publications")]
        public async Task<IActionResult> GetAll()
        {
            try
            {
                var publications = await _context.Publications.ToListAsync();
                return Ok(new ApiResponse<List<Publications>>
                {
                    Success = true,
                    Message = "Publications found",
                    Data = publications
                }); 
            } catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.Message
                });
            }
        }

        [HttpGet("{id}")]
        public async Task<IActionResult> GetById(int id)
        {
            try
            {
                var publications = await _context.Publications
                    .Where(p => p.account_id == id)
                    .ToListAsync();

                return Ok(new ApiResponse<List<Publications>>
                {
                    Success = true,
                    Message = "Publications found",
                    Data = publications
                });
            }
            catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.Message
                });
            }
        }   

        [HttpPost]
        public IActionResult Post([FromBody] CreatePublication payload)
        {
            try
            {
                var publication = new Publications
                {
                    account_id = payload.account_id,
                    content = payload.content,
                    created_at = DateTime.Now,
                    updated_at = DateTime.Now
                };
                _context.Publications.Add(publication);
                _context.SaveChanges();
                return Ok(new ApiResponse<Publications>
                {
                    Success = true,
                    Message = "Publication created",
                    Data = publication
                });
            }
            catch (Exception ex)
            {
                return StatusCode(500, new ApiResponse<object>
                {
                    Success = false,
                    Message = ex.Message
                });
            }
        }
    }
}