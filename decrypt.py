import os
from Crypto.PublicKey import RSA
from Crypto.Random import get_random_bytes
from Crypto.Cipher import AES, PKCS1_OAEP
import base64
from cryptography.fernet import Fernet # encrypt/decrypt files on target system
import webbrowser # to load webbrowser to go to specific website eg bitcoin
import sys


def decrypt():
    
    enc_fernet_key = sys.argv[1]
	# Private RSA key
	private_key = RSA.import_key(sys.argv[2])

	# Private decrypter
	private_crypter = PKCS1_OAEP.new(private_key)

	# Decrypted session key
	dec_fernet_key = private_crypter.decrypt(enc_fernet_key)
	
	print(dec_fernet_key)

	#print(sys.argv[1])

	# print(sys.argv[2])
    



decrypt()
