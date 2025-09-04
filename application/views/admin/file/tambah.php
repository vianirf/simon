<html>  
<head>  
       <title>Tutorial CodeIgniter with Gun Gun Priatna</title>  
</head>  
<body>  
       <h2>Upload Gambar</h2>  
       <?php echo form_open_multipart('c_upload/upload'); ?>  
       <table>  
               <tr>  
                       <td><input type="file" name="userfiles[]" /></td>  
                       <td><input type="file" name="userfiles[]" /></td>  
                       <td><input type="file" name="userfiles[]" /></td>  
               </tr>  
               <tr>  
                       <td><input type="submit" name="upload" value="upload"></td>  
               </tr>  
       </table>  
       <?php echo form_close();?>  
</body>  
</html>  