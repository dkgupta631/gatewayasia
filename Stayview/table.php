<?php include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>
<?php
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Bridge</title>
    <link rel="stylesheet" href="Style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 d-flex justify-content-center align-items-center tle">
                    <h3>Stay view</h3>

                </div>
                <!-- <div class="col-lg-4 d-flex justify-content-end align-items-center">
                    <div class="top-bx">
                        <h3>Type :</h3> <span>Rentals [R CON]</span>

                    </div>

                </div> -->
            </div>
            <div class="row mt-3 justify-content-center" style="padding: 15px; border-radius: 10px; background-color: #3649788d;">
                <div class="col-lg-4 status-flag">
                    <h3 class="text-center">Status Flag</h3>
                    
                        <div class="table-header justify-content-start">
                            <div class="status-bx">
                                <span class="bg-green"></span>
                                <h4 class="text-white"> Available</h4>
    
                            </div>
                            <div class="status-bx">
                                <span class="bg-orange"></span>
                                <h4 class="text-white">Tenanted</h4>
    
                            </div>
                            <div class="status-bx">
                                <span class="bg-sk-blue"></span>
                                <h4 class="text-white"> Reserved</h4>
    
                            </div>
                            <div class="status-bx">
                                <span class="bg-red"></span>
                                <h4 class="text-white">ooo</h4>
    
                            </div>
                            <div class="status-bx">
                                <span class="bg-brown"></span>
                                <h4 class="text-white">In House Guest</h4>
    
                            </div>
    
                        </div>
                        <div class="status-flag-bx" data-bs-toggle="modal" data-bs-target="#exampleModal">
                           <h3> 1st June 2024 - 16 June 2024</h3>

                        </div>
                        <div class="top-bx w-75 mt-3 px-4" data-bs-toggle="modal" data-bs-target="#typemodal">
                            <h3>Type :</h3> <span>Rentals [R CON]</span>
    
                        </div>
                </div>
                <div class="col-lg-4">
                    <div class="top-dtls-bx">
                        <ul>
                            <li>
                                Gateway Complex Phnom Penh
                            </li>
                            <li>Subdivisions : <span>5</span></li>
                            <li>Units : <span>100</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="top-dtls-bx">
                        <ul>
                           
                            <li class="bg-green">Total Available : <span>100</span></li>
                            <li class="bg-orange">Total Tenanted : <span >56</span></li>
                            <li class="bg-sk-blue">Total Reserved : <span >12</span></li>
                            <li class="bg-red">Total ooo : <span >22</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                
                <div class="col-lg-12 p-0">
                    
                    <div class="table-bx2 mt-3">
                        <table class="table">
                            <thead>
                              <tr>
                                <th scope="col">Unit No</th>
                                <th scope="col">1st June</th>
                                <th scope="col">2nd June</th>
                                <th scope="col">3rd June</th>
                                <th scope="col">4th June</th>
                                <th scope="col">5th June</th>
                                <th scope="col">6th June</th>
                                <th scope="col">7th June</th>
                                <th scope="col">10th June</th>
                                <th scope="col">11th June</th>
                                <th scope="col">12th June</th>
                                <th scope="col">13th June</th>
                                <th scope="col">14th June</th>
                                <th scope="col">15th June</th>
                                <th scope="col">16th June</th>
                              </tr>
                            </thead>
                            <tbody>
                                
                                <tr>
                                   
                                    <td>Office-15-31</td>
                                    
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                        <td class="p-0">
                                            <div class="bg-green td-div" ></div>
                                        </td>
                                    <td class="p-0">
                                        <div  class="bg-green td-div"></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                  
                                    <td>Office-15-42</td>
                                    <td class="p-0" colspan="14">
                                        <div class="d-flex justify-content-center align-items-center bg-orange td-div" >
                                            <div class="table-center-bx">
                                                <h3>Deal ID : <span>442</span></h3>
                                                <h3>Contract  ID : <span>CON/2023/001</span></h3>
                                                <h3>Expires on : <span class="text-danger">1st December 2024</span></h3>
                                            </div>

                                        </div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                   
                                    <td>Office-15-43</td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                  
                                    <td>Office-16-25</td>
                                    <td class="p-0" colspan="14">
                                        <div class="d-flex justify-content-center align-items-center bg-sk-blue td-div" >
                                            <div class="table-center-bx">
                                                <h3>Deal ID : <span>540</span></h3>
                                                <h3>Contract  ID : <span>CON/2023/090</span></h3>
                                            </div>

                                        </div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                 
                                    <td>Office-16-26</td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div  class="bg-sk-blue td-div"></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-sk-blue td-div" ></div>
                                    </td>
                                   
                                </tr>
                                <tr>
                                    <td colspan="15" class="text-start bg-gray  text-white ps-4" >Room Type</td>
                                </tr>
                                <tr>
                                 
                                    <td>1 Bed Room</td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                   
                                   
                                </tr>
                                <tr>
                               
                                    <td>Office-16-27</td>
                                    <td class="p-0" colspan="14">
                                        <div class="d-flex justify-content-center align-items-center bg-brown td-div" >
                                            <div class="table-center-bx">
                                                <h3 class="text-white">Looked For Inhouse Guest</h3>
                                              
                                            </div>

                                        </div>
                                    </td>
                                   
                                </tr>
                                <tr>
                                  
                                    <td>Office-16-43</td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-brown td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                 
                                    <td>Office-19-33</td>
                                    <td class="p-0" colspan="13">
                                        <div class="d-flex justify-content-center align-items-center bg-orange" style="width: 100% ; height: 50px; padding: 10px;">
                                            <div class="table-center-bx">
                                                <h3>Deal ID : <span>566</span></h3>
                                                <h3>Contract  ID : <span>CON/2023/999</span></h3>
                                                <h3>Expires on : <span class="text-danger">15th June 2024</span></h3>
                                            </div>

                                        </div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="d-flex justify-content-center align-items-center bg-red" style="width: 100% ; height: 50px; padding: 10px;"></div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                  
                                    <td>Office-20-42</td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-orange td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <td colspan="15" class="text-start text-white ps-4 bg-gray">Room Type</td>
                                </tr>
                                <tr>
                                 
                                    <td >2 Bed Room</td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-yellow td-div" ></div>
                                    </td>
                                   
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                    <td class="p-0">
                                        <div class="bg-green td-div" ></div>
                                    </td>
                                   
                                   
                                </tr>
                                <tr>
                                
                                    <td>Office-20-48</td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div " ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                    <td class="p-0" >
                                        <div class="bg-red td-div" ></div>
                                    </td>
                                </tr>
                              
                            </tbody>
                          </table>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <!-- Button trigger modal -->

  
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
         <div>
            <div class="calendar-container">
                <div class="calendar-month-arrow-container">
                  <div class="calendar-month-year-container">
                    <select class="calendar-years"></select>
                    <select class="calendar-months">
                    </select>
                  </div>
                  <div class="calendar-month-year">
                  </div>
                  <div class="calendar-arrow-container">
                    <button class="calendar-today-button"></button>
                    <button class="calendar-left-arrow">
                      ← </button>
                    <button class="calendar-right-arrow"> →</button>
                  </div>
                </div>
                <ul class="calendar-week">
                </ul>
                <ul class="calendar-days">
                </ul>
              </div>
              
         </div>
        </div>
        
      </div>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="typemodal" tabindex="-1" aria-labelledby="typemodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
         <div class="modal-forms">
            <label for="typeselect">Select type</label>
            <select class="form-select shadow-none mt-2" aria-label="Default select example">
                <option selected>Select One</option>
                <option >Rentals [R con]</option>
                <option>Deals [S con]</option>
                <option >Hotels [H con]</option>
              </select>
           
              
         </div>
        </div>
        <div class="modal-footer justify-content-center">
            <button type="submit" class="modal-footer-btn">OK</button>
        </div>
        
      </div>
    </div>
  </div>




<script src="./calender.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>