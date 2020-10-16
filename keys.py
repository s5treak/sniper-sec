import os
from Crypto.PublicKey import RSA
from Crypto.Random import get_random_bytes
from Crypto.Cipher import AES, PKCS1_OAEP
import base64
from cryptography.fernet import Fernet # encrypt/decrypt files on target system
import webbrowser # to load webbrowser to go to specific website eg bitcoin
import sys



def generateRSA():    
    # Generates RSA Encryption + Decryption keys / Public + Private keys
  

    key = RSA.generate(2048)

    private_key = key.exportKey()
    
    public_key = key.publickey().exportKey()

    # with open('private.pem', 'wb') as f:
    #     f.write(private_key)

    # with open('public.pem', 'wb') as f:
    # 	f.write(private_key)
	

    # arr = [private_key, public_key]

    # v = public_key.decode('utf8')

    #print(sys.argv[1])

    print(public_key.decode('utf8'))

    print(private_key.decode('utf8'))

 #    print(os.getcwd())

 #    file = os.getcwd()+'/public/kalu.txt'

 #    with open(file, 'rb') as f:
 #    	enc_fernet_key = f.read()
     

 #    print(enc_fernet_key)

 #    get = os.getcwd()+'/public/private.pem'

 #    #print(os.getcwd()+'/public/private.pem')

 #    with open(get, 'r') as f:
 #    	key = f.read()

    
 #    private_key = RSA.import_key(key)

	# #print(private_key)

	# # Private decrypter
	# private_crypter = PKCS1_OAEP.new(private_key)

	# dec_fernet_key = private_crypter.decrypt(enc_fernet_key    )

	# print(dec_fernet_key)
	# with open('PUT_ME_ON_DESKTOP.txt', 'wb') as f:
	    #f.write(dec_fernet_key)








   
   


generateRSA()